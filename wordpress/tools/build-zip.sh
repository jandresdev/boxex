#!/usr/bin/env bash
# Genera paquetes versionados en releases/boxex-<versión>/ (por j-developer.com):
#   boxex-core (código, liviano) · boxex-theme · boxex-medios-img/pdf/video (contenido inicial).
set -euo pipefail
cd "$(dirname "$0")/.."
tv=$(grep -m1 '^Version:' boxex/style.css | awk '{print $2}')
pv=$(grep -m1 'Version:' boxex-core/boxex-core.php | awk '{print $NF}')
npm run build:css --silent
out="$PWD/releases/boxex-${tv}"
stage=$(mktemp -d)
trap 'rm -rf "$stage"' EXIT
rm -rf "$out" && mkdir -p "$out"

# Plugin núcleo sin medios pesados.
cp -r boxex-core "$stage/boxex-core"
rm -rf "$stage/boxex-core/defaults/img" "$stage/boxex-core/defaults/pdf" "$stage/boxex-core/defaults/video"
( cd "$stage" && zip -qr "$out/boxex-core-${pv}.zip" boxex-core -x '*.DS_Store' )

# Tema.
zip -qr "$out/boxex-theme-${tv}.zip" boxex -x '*.DS_Store' 'boxex/assets/css/src/*'

# Paquetes de medios (plugins inertes que solo aportan archivos).
for k in img pdf video; do
	d="$stage/boxex-medios-$k"
	mkdir -p "$d/defaults"
	cp -r "boxex-core/defaults/$k" "$d/defaults/$k"
	cat > "$d/boxex-medios-$k.php" <<PHP
<?php
/**
 * Plugin Name:       Boxex Medios ($k)
 * Description:       Contenido inicial ($k) para el sitio Boxex. Instálalo antes de activar «Boxex Core». No requiere configuración.
 * Version:           ${pv}
 * Author:            j-developer.com
 * Author URI:        https://j-developer.com
 * License:           GPL-2.0-or-later
 */
defined( 'ABSPATH' ) || exit;
PHP
	( cd "$stage" && zip -qr "$out/boxex-medios-$k-${pv}.zip" "boxex-medios-$k" -x '*.DS_Store' )
done
( cd "$out" && sha256sum *.zip > SHA256SUMS.txt )
ls -lh "$out"
