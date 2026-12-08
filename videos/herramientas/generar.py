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


def estilos_de_leccion(ruta):
    html = ruta.read_text(encoding='utf-8')
    head = html.split('</head>')[0]
    return '\n'.join(re.findall(r'<style[^>]*>(.*?)</style>', head, flags=re.S))


def construir_linea_de_tiempo(guion, pron):
    escenas, audio, sr = [], array.array('h'), None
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
            muestras, _ = sintetizar(f['texto'], pron)
            dur = len(muestras) / sr
            f['ini'], f['fin'] = t, t + dur
            fin = t + dur
            if f.get('escribe'):
                n = len(re.sub(r'\s', '', f['escribe']))
                ventana = max(dur * 0.85, 0.5)
                cps = min(CPS_MAX, max(CPS_MIN, n / ventana))
                f['iniEscritura'] = t + 0.25
                f['finEscritura'] = f['iniEscritura'] + n / cps
                fin = max(fin, f['finEscritura'] + 0.3)
            audio.extend(muestras)
            silencio(fin - (t + dur))
            silencio(PAUSA_FRASE)
            t = fin + PAUSA_FRASE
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

    print('1/4 Voz…', flush=True)
    escenas, audio, sr, duracion = construir_linea_de_tiempo(guion, pron)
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
        '-i', str(trabajo / 'voz.wav'),
        '-vf', f'fps={a.fps},format=yuv420p', '-c:v', 'libx264', '-preset', 'medium', '-crf', '20',
        '-af', 'highpass=f=70,loudnorm=I=-16:TP=-1.5:LRA=11,aresample=48000',
        '-c:a', 'aac', '-b:a', '160k', '-t', f'{duracion:.3f}',
        '-movflags', '+faststart', str(mp4)], check=True)

    print('4/4 Subtítulos…', flush=True)
    srt(escenas, salida / f'{nombre}.srt')
    print(f'Hecho: {mp4} ({duracion / 60:.1f} min)')


if __name__ == '__main__':
    main()
