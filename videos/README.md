# Vídeos de las lecciones

Proceso reproducible para convertir cada lección del curso en un vídeo:
diapositivas, código que se va escribiendo, resultado en vivo y voz sintética en español.

Nada de esta carpeta forma parte de la web publicada.

## Cómo se genera un vídeo

```bash
# 1. Solo la primera vez: descarga Bootstrap, tipografías y la voz
videos/herramientas/preparar.sh

# 2. Generar el vídeo de una lección
python3 videos/herramientas/generar.py videos/guiones/leccion-03-colores-y-temas.yaml
#    → videos/salida/leccion-03-colores-y-temas.mp4  (1920×1080, 30 fps)
#    → videos/salida/leccion-03-colores-y-temas.srt  (subtítulos)

# Revisar el diseño sin renderizar todo: capturas de cada escena
python3 videos/herramientas/generar.py videos/guiones/leccion-03-colores-y-temas.yaml --fotos fin
```

Necesita Python 3, Node/npm, ffmpeg y Chromium (Playwright). Si Chromium está en otra ruta,
indícala con la variable `CHROMIUM`.

## Piezas

| Archivo | Para qué sirve |
|---|---|
| `guiones/*.yaml` | Un guion por lección: escenas, frases de la narración y el código que se teclea en cada frase |
| `herramientas/reproductor.html` | La «plantilla» visual: portada, listas, editor de código y navegador con el resultado |
| `herramientas/generar.py` | Voz (Piper) → línea de tiempo → fotogramas (Chromium) → MP4 (ffmpeg) |
| `herramientas/pronunciacion.yaml` | Cómo debe leer la voz palabras en inglés (`theme`, `primary`…). Solo afecta al audio |

## Tipos de escena

- `portada` y `cierre`: título grande.
- `puntos`: lista que aparece punto a punto (`muestra: n` en cada frase).
- `codigo`: editor a la izquierda y navegador a la derecha.
  - `escribe:` en una frase teclea ese código mientras se dice.
  - `resultado: codigo` pinta en vivo el HTML tecleado; `resultado_html` muestra una demo fija.
  - `aplicar_css: true` aplica el CSS tecleado al resultado.
  - `tema: dark` en una frase pone el resultado en modo oscuro.
  - `animar` cambia una variable CSS poco a poco (por ejemplo, el tono de un color).

La duración de cada vídeo sale sola de la narración: lecciones cortas, vídeos cortos.

## Voz

La voz definitiva es una grabación propia:

```bash
# 1. Guion de lectura para grabar (frases numeradas)
python3 videos/herramientas/generar.py videos/guiones/leccion-03-colores-y-temas.yaml --lectura

# 2. Vídeo con la grabación: un archivo con toda la lección (pausa de ~2 s entre frases)…
python3 videos/herramientas/generar.py videos/guiones/leccion-03-colores-y-temas.yaml --voz grabacion.m4a
#    …o una carpeta con un audio por frase (001.m4a, 002.m4a…)
python3 videos/herramientas/generar.py videos/guiones/leccion-03-colores-y-temas.yaml --voz carpeta/
```

Con un solo archivo, el programa corta por las pausas largas y usa la duración esperada de
cada frase para no confundirse con una pausa dentro de una frase. Revisa el `.srt` si algo no cuadra.
El ritmo del vídeo (cuándo aparece cada punto y cuándo se teclea el código) se ajusta solo a tu voz.

Sin `--voz` se usa una voz sintética provisional (Piper, `es-mls_10246-low`, CC BY 4.0) para
revisar el montaje.
