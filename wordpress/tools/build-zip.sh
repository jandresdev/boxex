#!/usr/bin/env bash
# Genera dist/boxex-core.zip y dist/boxex.zip listos para "Plugins/Temas > Añadir nuevo > Subir".
set -euo pipefail
cd "$(dirname "$0")/.."
npm run build:css --silent
rm -rf dist && mkdir -p dist
# El CSS fuente (Tailwind) no es necesario en producción.
zip -qr dist/boxex-core.zip boxex-core -x '*.DS_Store'
zip -qr dist/boxex.zip boxex -x '*.DS_Store' 'boxex/assets/css/src/*'
ls -lh dist/*.zip
