#!/usr/bin/env bash
# Prepara todo lo necesario para generar vídeos (solo hace falta una vez).
#   - Python: piper-tts (voz sintética), pyyaml, playwright
#   - Bootstrap 6, Bootstrap Icons y highlight.js desde npm
#   - Tipografías Inter, Space Grotesk y JetBrains Mono
#   - Una voz en español para Piper
set -euo pipefail
cd "$(dirname "$0")"
V=vendor
mkdir -p "$V" "$V/fonts" "$V/voces"

pip install -q piper-tts pyyaml playwright

tmp=$(mktemp -d)
( cd "$tmp" && npm pack -s bootstrap@6.0.0-alpha.2 bootstrap-icons@1.13.2 @highlightjs/cdn-assets@11 >/dev/null )
for f in "$tmp"/*.tgz; do mkdir -p "$f.d"; tar xzf "$f" -C "$f.d"; done
cp "$tmp"/bootstrap-6*.d/package/dist/css/bootstrap.min.css "$V/"
mkdir -p "$V/icons/fonts"
cp "$tmp"/bootstrap-icons-*.d/package/font/bootstrap-icons.min.css "$V/icons/"
cp "$tmp"/bootstrap-icons-*.d/package/font/fonts/* "$V/icons/fonts/"
cp "$tmp"/highlightjs-*.d/package/highlight.min.js "$V/"
cp "$tmp"/highlightjs-*.d/package/styles/github-dark.min.css "$V/hl.css"

# Tipografías (Google Fonts) descargadas en local
UA="Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/120 Safari/537.36"
curl -sS -A "$UA" "https://fonts.googleapis.com/css2?family=Inter:wght@300..800&family=Space+Grotesk:wght@500;700&family=JetBrains+Mono:wght@400;600&display=block" > "$tmp/fonts.css"
python3 - "$tmp/fonts.css" "$V" <<'PY'
import re, sys, urllib.request, os
css = open(sys.argv[1]).read(); out = sys.argv[2]
def bajar(m):
    url = m.group(1); nombre = 'fonts/' + url.split('/')[-1]
    destino = os.path.join(out, nombre)
    if not os.path.exists(destino):
        urllib.request.urlretrieve(url, destino)
    return f'url({nombre})'
open(os.path.join(out, 'fonts.css'), 'w').write(re.sub(r'url\((https://[^)]+)\)', bajar, css))
PY

# Voz de Piper en español (licencia CC BY 4.0, dataset MLS)
VOZ=es-mls_10246-low
if [ ! -f "$V/voces/$VOZ.onnx" ]; then
  curl -sSL "https://github.com/rhasspy/piper/releases/download/v0.0.2/voice-$VOZ.tar.gz" | tar xz -C "$V/voces"
fi
rm -rf "$tmp"
echo "Listo: herramientas preparadas en $(pwd)/$V"
