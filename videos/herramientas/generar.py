#!/usr/bin/env python3
"""Genera el vídeo de una lección a partir de su guion.

Uso:
    python3 videos/herramientas/generar.py videos/guiones/leccion-03-colores-y-temas.yaml [--salida DIR] [--fps 30]

Pasos:
  1. Lee el guion (YAML) y convierte cada frase en voz con Piper.
  2. Calcula la línea de tiempo: cuándo empieza cada escena, cada frase y cada trozo de código.
  3. Abre reproductor.html en Chromium (Playwright) y captura solo los fotogramas que cambian.
  4. Une fotogramas y audio con ffmpeg en un MP4 1080p, y escribe los subtítulos (.srt).
"""
import argparse, array, hashlib, json, os, re, shutil, subprocess, sys, wave
from pathlib import Path

import yaml

AQUI = Path(__file__).resolve().parent
RAIZ = AQUI.parent.parent                    # raíz del repositorio del curso
VENDOR = AQUI / 'vendor'
VOZ = VENDOR / 'voces' / 'es-mls_10246-low.onnx'
CACHE = AQUI.parent / '.cache'

# Ritmo
PAUSA_FRASE = 0.35      # silencio entre frases
CPS_LECTURA = 12.5      # vídeo sin voz: caracteres por segundo al leer en voz alta
PAUSA_MUDO = 1.2        # y deja más respiro entre frases
INICIO_ESCENA = 0.6     # silencio al empezar cada escena
FIN_ESCENA = 0.9        # silencio al terminar cada escena
CPS_MIN, CPS_MAX = 14, 38   # caracteres por segundo al teclear
VELOCIDAD_VOZ = 1.0     # >1 más lento, <1 más rápido (length_scale de Piper)


def cargar_pronunciacion():
    datos = yaml.safe_load((AQUI / 'pronunciacion.yaml').read_text(encoding='utf-8')) or {}
    # las expresiones largas primero
    return sorted(datos.items(), key=lambda kv: -len(kv[0]))


def texto_para_voz(texto, pron):
    t = texto
    for palabra, dicho in pron:
        t = re.sub(r'(?<![\w-])' + re.escape(palabra) + r'(?![\w])', dicho, t, flags=re.IGNORECASE)
    t = re.sub(r'(?<=\w)-(?=\w)', ' ', t)        # theme-primary → theme primary
    t = t.replace('…', '.').replace('🎯', '')
    return t.strip()


def sintetizar(texto, pron):
    """Devuelve (muestras int16, frecuencia). Usa caché por texto."""
    dicho = texto_para_voz(texto, pron)
    h = hashlib.sha1(f'{VOZ.name}|{VELOCIDAD_VOZ}|{dicho}'.encode()).hexdigest()[:16]
    CACHE.mkdir(parents=True, exist_ok=True)
    wav = CACHE / f'{h}.wav'
    if not wav.exists():
        subprocess.run([sys.executable, '-m', 'piper', '-m', str(VOZ), '-f', str(wav),
                        '--length-scale', str(VELOCIDAD_VOZ), '--sentence-silence', '0.25'],
                       input=dicho.encode(), check=True, capture_output=True)
    with wave.open(str(wav)) as w:
        sr = w.getframerate()
        muestras = array.array('h', w.readframes(w.getnframes()))
    return muestras, sr


SR_GRABACION = 48000


def leer_pcm(ruta, filtro=None):
    """Lee cualquier audio (wav, mp3, m4a…) como muestras int16 mono a 48 kHz."""
    cmd = ['ffmpeg', '-loglevel', 'error', '-i', str(ruta)]
    if filtro:
        cmd += ['-af', filtro]
    cmd += ['-ac', '1', '-ar', str(SR_GRABACION), '-f', 's16le', '-']
    return array.array('h', subprocess.run(cmd, check=True, capture_output=True).stdout)


# Quita el silencio del principio y del final de cada frase grabada
RECORTE = ('silenceremove=start_periods=1:start_threshold=-45dB:start_silence=0.05,'
           'areverse,silenceremove=start_periods=1:start_threshold=-45dB:start_silence=0.15,areverse')


def frases_grabadas(ruta, n, esperadas):
    """Devuelve una lista con el audio de cada una de las n frases.

    ruta puede ser:
      - una carpeta con un archivo por frase (001.wav, 002.m4a…), en orden;
      - un único archivo con toda la lección leída, dejando una pausa larga
        (unos 2 segundos) entre frase y frase: se corta por los n-1 silencios más largos.
    """
    ruta = Path(ruta)
    if ruta.is_dir():
        archivos = sorted(f for f in ruta.iterdir() if f.suffix.lower() in ('.wav', '.mp3', '.m4a', '.ogg', '.flac', '.aac'))
        if len(archivos) != n:
            sys.exit(f'La carpeta {ruta} tiene {len(archivos)} audios y el guion tiene {n} frases.')
        return [leer_pcm(f, RECORTE) for f in archivos]

    r = subprocess.run(['ffmpeg', '-i', str(ruta), '-af', 'silencedetect=noise=-40dB:d=0.5', '-f', 'null', '-'],
                       capture_output=True, text=True)
    ini = [float(x) for x in re.findall(r'silence_start: ([\d.]+)', r.stderr)]
    fin = [float(x) for x in re.findall(r'silence_end: ([\d.]+)', r.stderr)]
    m = re.search(r'Duration: (\d+):(\d+):([\d.]+)', r.stderr)
    total = int(m.group(1)) * 3600 + int(m.group(2)) * 60 + float(m.group(3)) if m else 1e9
    fin += [total] * (len(ini) - len(fin))
    # sin contar el silencio del principio ni el del final de la grabación
    silencios = [(a, b) for a, b in zip(ini, fin) if a > 0.3 and b < total - 0.3]
    if len(silencios) < n - 1:
        sys.exit(f'En la grabación solo hay {len(silencios) + 1} trozos separados por pausas y el guion tiene {n} frases. '
                 'Deja una pausa de unos 2 segundos entre frase y frase.')
    cortes = elegir_cortes(silencios, esperadas, total)
    todo = leer_pcm(ruta)
    limites = [0] + [int(c * SR_GRABACION) for c in cortes] + [len(todo)]
    trozos = []
    tmp = CACHE / 'trozo.raw'
    CACHE.mkdir(parents=True, exist_ok=True)
    for a, b in zip(limites, limites[1:]):
        tmp.write_bytes(todo[a:b].tobytes())
        trozos.append(leer_pcm_raw(tmp))
    return trozos


def duracion_hablada(muestras, sr, umbral=180):
    """Segundos entre el primer y el último sonido (sin silencios de los extremos)."""
    i = next((k for k, v in enumerate(muestras) if abs(v) > umbral), 0)
    j = next((k for k in range(len(muestras) - 1, -1, -1) if abs(muestras[k]) > umbral), len(muestras))
    return max(0.3, (j - i) / sr)


def elegir_cortes(silencios, esperadas, total):
    """Elige n-1 pausas donde cortar la grabación.

    Combina dos pistas: las pausas largas (entre frases dejas ~2 s) y la duración
    esperada de cada frase (la de la voz sintética, a escala). Así una pausa larga
    dentro de una frase no descuadra el resto.
    """
    n = len(esperadas)
    largas = sorted((b - a for a, b in silencios), reverse=True)[:n - 1]
    hueco = sum(largas) / max(1, len(largas))          # pausa típica entre frases
    escala = max(0.2, (total - hueco * (n - 1)) / sum(esperadas))
    pos = [0.0] + [(a + b) / 2 for a, b in silencios] + [total]
    dur = [0.0] + [b - a for a, b in silencios] + [0.0]
    m = len(pos)
    INF = float('inf')
    # coste[k][j]: mejor coste con k frases terminadas y el último corte en pos[j]
    coste = [[INF] * m for _ in range(n + 1)]
    previo = [[-1] * m for _ in range(n + 1)]
    coste[0][0] = 0.0
    for k in range(1, n + 1):
        e = esperadas[k - 1] * escala + hueco
        for j in range(1, m):
            if k < n and j == m - 1:
                continue
            if k == n and j != m - 1:
                continue
            mejor, de = INF, -1
            for i in range(0, j):
                c0 = coste[k - 1][i]
                if c0 == INF:
                    continue
                largo = pos[j] - pos[i]
                c = c0 + ((largo - e) / max(e, 1.0)) ** 2 - (0 if j == m - 1 else 1.5 * min(dur[j], hueco))
                if c < mejor:
                    mejor, de = c, i
            coste[k][j], previo[k][j] = mejor, de
    j, cortes = m - 1, []
    for k in range(n, 0, -1):
        j = previo[k][j]
        if k > 1:
            cortes.append(pos[j])
    return sorted(cortes)


def leer_pcm_raw(ruta):
    out = subprocess.run(['ffmpeg', '-loglevel', 'error', '-f', 's16le', '-ar', str(SR_GRABACION), '-ac', '1', '-i', str(ruta),
                          '-af', RECORTE, '-f', 's16le', '-'], check=True, capture_output=True).stdout
    return array.array('h', out)


def mmss(s):
    return f'{int(s // 60)}:{int(s % 60):02}'


def lectura(guion, ruta, escenas=None):
    """Escribe el guion de lectura para grabar la voz (con los tiempos del vídeo mudo si se pasan escenas)."""
    out = [f"# Guion de lectura · {guion.get('etiqueta', '')} · {guion['titulo']}", '']
    if escenas:
        out += ['Cómo grabar encima del vídeo sin voz (por ejemplo, en Canva):', '',
                '- Cada frase lleva el minuto y segundo en que aparece en el vídeo: **[0:12]**. Empieza a leerla en ese momento.',
                '- Hay margen: el vídeo está pensado para leer con calma. Si acabas antes, no pasa nada.',
                '- Cuando el código se escribe en pantalla, la frase lo acompaña: léela mientras se escribe.',
                f"- Duración total del vídeo: {mmss(escenas[-1]['fin'])}.", '',
                'Si prefieres grabar sin mirar el vídeo, también vale: graba todas las frases seguidas, con unos 2 segundos de silencio entre una y otra, y te monto el vídeo a tu ritmo.', '']
        tiempos = iter([f['ini'] for e in escenas for f in e['frases']])
    else:
        out += ['Cómo grabar:', '',
           '- Lee las frases en orden, con calma.',
           '- **Deja unos 2 segundos de silencio entre frase y frase** (y no hagas pausas tan largas dentro de una frase).',
           '- Si te equivocas, para, deja la pausa y repite la frase entera; luego borra el trozo malo antes de entregar el audio.',
           '- Vale cualquier formato (m4a, mp3, wav). También puedes grabar un archivo por frase (001, 002…).', '']
    n = 0
    for e in guion['escenas']:
        cab = e.get('titulo') or guion['titulo']
        if e.get('numero'):
            cab = f"{e['numero']}. {cab}"
        out += [f'## {cab}', '']
        for item in e.get('voz', []):
            n += 1
            texto = item if isinstance(item, str) else item['texto']
            out.append(f'{n}. **[{mmss(next(tiempos))}]** {texto}' if escenas else f'{n}. {texto}')
        out.append('')
    out.append(f'_Total: {n} frases._')
    ruta.write_text('\n'.join(out) + '\n', encoding='utf-8')
    return n


def estilos_de_leccion(ruta):
    html = ruta.read_text(encoding='utf-8')
    head = html.split('</head>')[0]
    return '\n'.join(re.findall(r'<style[^>]*>(.*?)</style>', head, flags=re.S))


def duracion_lectura(texto):
    """Tiempo que tarda una persona en leer la frase en voz alta, con calma."""
    t = texto.strip()
    return max(1.5, len(t) / CPS_LECTURA + 0.3 * len(re.findall(r'[,;:]', t)) + 0.5 * len(re.findall(r'[.?!…](?=\s)', t)))


def construir_linea_de_tiempo(guion, pron, grabadas=None, mudo=False, pausa=PAUSA_FRASE):
    escenas, audio, sr = [], array.array('h'), (SR_GRABACION if grabadas else None)
    cola = list(grabadas) if grabadas else None
    t = 0.0

    def silencio(seg):
        nonlocal audio
        audio.extend([0] * int(round(seg * sr)))

    for e in guion['escenas']:
        e = dict(e)
        e['ini'] = t
        frases = []
        voz = e.get('voz', [])
        if sr is None:
            _, sr = sintetizar('Hola.', pron)
        silencio(INICIO_ESCENA); t += INICIO_ESCENA
        for item in voz:
            f = {'texto': item} if isinstance(item, str) else dict(item)
            if mudo:
                dur = duracion_lectura(f['texto'])
                muestras = array.array('h', [0]) * int(round(dur * sr))
            else:
                muestras = cola.pop(0) if cola is not None else sintetizar(f['texto'], pron)[0]
                dur = len(muestras) / sr
            f['ini'], f['fin'] = t, t + dur
            fin = t + dur
            if f.get('escribe') or f.get('cambia'):
                n = len(re.sub(r'\s', '', f.get('escribe') or f['cambia']['a']))
                ventana = max(dur * 0.85, 0.5)
                cps = min(CPS_MAX, max(CPS_MIN, n / ventana))
                f['iniEscritura'] = t + 0.25
                f['finEscritura'] = f['iniEscritura'] + n / cps
                fin = max(fin, f['finEscritura'] + 0.3)
            audio.extend(muestras)
            silencio(fin - (t + dur))
            silencio(pausa)
            t = fin + pausa
            frases.append(f)
        silencio(FIN_ESCENA); t += FIN_ESCENA
        e['fin'] = t
        e['frases'] = frases
        e['trozos'] = [f['escribe'] for f in frases if f.get('escribe')]
        e.pop('voz', None)
        if e['tipo'] == 'codigo':
            e['sinResultado'] = not (e.get('resultado') or e.get('resultado_html'))
        escenas.append(e)
    return escenas, audio, sr, t


def srt(escenas, ruta):
    def hms(s):
        ms = int(round(s * 1000)); h, ms = divmod(ms, 3600000); m, ms = divmod(ms, 60000); s, ms = divmod(ms, 1000)
        return f'{h:02}:{m:02}:{s:02},{ms:03}'
    n, out = 0, []
    for e in escenas:
        for f in e['frases']:
            n += 1
            out.append(f"{n}\n{hms(f['ini'])} --> {hms(f['fin'] + 0.2)}\n{f['texto']}\n")
    ruta.write_text('\n'.join(out), encoding='utf-8')


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('guion')
    ap.add_argument('--salida', default=str(AQUI.parent / 'salida'))
    ap.add_argument('--fps', type=int, default=30)
    ap.add_argument('--hasta', type=float, default=None, help='renderizar solo los primeros N segundos (pruebas)')
    ap.add_argument('--fotos', default=None, help='solo capturas: "fin" de cada escena o lista de segundos "12,40.5"')
    ap.add_argument('--voz', default=None, help='tu grabación: un archivo con toda la lección o una carpeta con un audio por frase')
    ap.add_argument('--lectura', action='store_true', help='solo escribe el guion de lectura (.md) para grabar la voz')
    ap.add_argument('--mudo', action='store_true', help='vídeo sin voz, a ritmo pausado, + guion de lectura con tiempos (para grabar encima, p. ej. en Canva)')
    a = ap.parse_args()

    ruta_guion = Path(a.guion)
    guion = yaml.safe_load(ruta_guion.read_text(encoding='utf-8'))
    pron = cargar_pronunciacion()
    nombre = ruta_guion.stem
    salida = Path(a.salida); salida.mkdir(parents=True, exist_ok=True)
    trabajo = CACHE / nombre
    if trabajo.exists():
        shutil.rmtree(trabajo)
    (trabajo / 'f').mkdir(parents=True)

    if a.lectura:
        n = lectura(guion, salida / f'{nombre}-lectura.md')
        print(f'Guion de lectura: {salida / (nombre + "-lectura.md")} ({n} frases)')
        return

    for e in guion['escenas']:
        for it in e.get('voz', []):
            if not isinstance(it, str) and 'texto' not in it:
                sys.exit(f'Frase sin texto en «{e.get("titulo")}»: {it} (¿faltan comillas por un «:»?)')

    print('1/4 Voz…', flush=True)
    grabadas = None
    if a.voz:
        n = sum(len(e.get('voz', [])) for e in guion['escenas'])
        grabadas = frases_grabadas(a.voz, n, [duracion_hablada(*sintetizar(it if isinstance(it, str) else it['texto'], pron)) for e in guion['escenas'] for it in e.get('voz', [])])
        print(f'   {n} frases de tu grabación', flush=True)
    if a.mudo:
        escenas, audio, sr, duracion = construir_linea_de_tiempo(guion, pron, None, mudo=True, pausa=PAUSA_MUDO)
        nombre += '-sin-voz'
        lectura(guion, salida / f'{ruta_guion.stem}-lectura.md', escenas)
    else:
        escenas, audio, sr, duracion = construir_linea_de_tiempo(guion, pron, grabadas)
    if a.hasta:
        duracion = min(duracion, a.hasta)
    with wave.open(str(trabajo / 'voz.wav'), 'w') as w:
        w.setnchannels(1); w.setsampwidth(2); w.setframerate(sr)
        w.writeframes(audio.tobytes())

    datos = {
        'titulo': guion['titulo'], 'etiqueta': guion.get('etiqueta', ''),
        'escenas': escenas, 'duracion': duracion,
        'cssLeccion': estilos_de_leccion(RAIZ / guion['leccion']) if guion.get('estilos_leccion') else '',
    }

    print(f'2/4 Fotogramas ({duracion:.0f} s)…', flush=True)
    from playwright.sync_api import sync_playwright
    lista = []
    with sync_playwright() as p:
        exe = os.environ.get('CHROMIUM') or ('/opt/pw-browsers/chromium' if os.path.exists('/opt/pw-browsers/chromium') else None)
        nav = p.chromium.launch(executable_path=exe, args=['--allow-file-access-from-files'])
        pag = nav.new_page(viewport={'width': 1920, 'height': 1080}, device_scale_factor=1)
        pag.on('pageerror', lambda err: print('   ⚠️ Error en el reproductor:', err, flush=True))
        pag.goto((AQUI / 'reproductor.html').as_uri())
        pag.evaluate('d => preparar(d)', datos)
        pag.evaluate('document.fonts.ready.then(() => true)')
        if a.fotos:
            if a.fotos == 'fin':
                tiempos = [e['fin'] - 0.05 for e in escenas] + [e['frases'][len(e['frases']) // 2]['ini'] + 0.5 for e in escenas if e['frases']]
            else:
                tiempos = [float(x) for x in a.fotos.split(',')]
            for t in sorted(tiempos):
                pag.evaluate('t => pintar(t)', t)
                pag.screenshot(path=str(salida / f'foto-{t:07.2f}.png'))
            print('Capturas en', salida)
            return
        total = int(duracion * a.fps)
        claves = pag.evaluate('([n, fps]) => Array.from({length: n}, (_, i) => clave(i / fps))', [total, a.fps])
        cambios = [i for i in range(total) if i == 0 or claves[i] != claves[i - 1]]
        print(f'   {len(cambios)} fotogramas distintos de {total}', flush=True)
        for j, i in enumerate(cambios):
            pag.evaluate('t => pintar(t)', i / a.fps)
            png = trabajo / 'f' / f'{j:06}.png'
            pag.screenshot(path=str(png))
            fin = cambios[j + 1] if j + 1 < len(cambios) else total
            lista.append((png, (fin - i) / a.fps))
            if j % 200 == 0:
                print(f'   {j}/{len(cambios)}', flush=True)
        nav.close()

    with open(trabajo / 'lista.txt', 'w') as f:
        for png, d in lista:
            f.write(f"file '{png}'\nduration {d:.5f}\n")
        f.write(f"file '{lista[-1][0]}'\n")

    print('3/4 Montaje…', flush=True)
    mp4 = salida / f'{nombre}.mp4'
    subprocess.run([
        'ffmpeg', '-y', '-loglevel', 'error',
        '-f', 'concat', '-safe', '0', '-i', str(trabajo / 'lista.txt'),
        *([] if a.mudo else ['-i', str(trabajo / 'voz.wav')]),
        '-vf', f'fps={a.fps},format=yuv420p', '-c:v', 'libx264', '-preset', 'medium', '-crf', '20',
        *(['-an'] if a.mudo else ['-af', 'highpass=f=70,loudnorm=I=-16:TP=-1.5:LRA=11,aresample=48000',
                                   '-c:a', 'aac', '-b:a', '160k']),
        '-t', f'{duracion:.3f}',
        '-movflags', '+faststart', str(mp4)], check=True)

    print('4/4 Subtítulos…', flush=True)
    srt(escenas, salida / f'{ruta_guion.stem}.srt')
    print(f'Hecho: {mp4} ({duracion / 60:.1f} min)')


if __name__ == '__main__':
    main()
