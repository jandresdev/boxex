#!/usr/bin/env bash
# Genera paquetes versionados en releases/boxex-<versión>/ (por j-developer.com).
# Versión = cabecera "Version:" del tema y del plugin.
set -euo pipefail
cd "$(dirname "$0")/.."
tv=$(grep -m1 '^Version:' boxex/style.css | awk '{print $2}')
pv=$(grep -m1 'Version:' boxex-core/boxex-core.php | awk '{print $NF}')
npm run build:css --silent
out="releases/boxex-${tv}"
rm -rf "$out" && mkdir -p "$out"
zip -qr "$out/boxex-core-${pv}.zip" boxex-core -x '*.DS_Store'
zip -qr "$out/boxex-theme-${tv}.zip" boxex -x '*.DS_Store' 'boxex/assets/css/src/*'
( cd "$out" && sha256sum *.zip > SHA256SUMS.txt )
ls -lh "$out"
