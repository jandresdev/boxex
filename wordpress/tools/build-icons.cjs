/** Genera boxex-core/inc/icons.php con los íconos Lucide usados por el tema. */
const fs = require("fs"), path = require("path")
const dir = path.resolve(__dirname, "../../node_modules/lucide-react/dist/esm/icons")
const names = ["arrow-left","arrow-right","arrow-up-right","chart-column","check","circle-check","chevron-down","chevron-left","chevron-right","clock","credit-card","download","external-link","eye","file-down","file-text","gavel","handshake","heart-handshake","circle-question-mark","house","hourglass","mail","map-pin","menu","message-circle","package","package-x","phone","plane","scale","search","search-check","send","shield-check","shopping-bag","star","wallet","x","globe","timer","package-open","package-check","truck","navigation","locate-fixed","plus","minus","building"]
const out = {}
for (const n of names) {
  const f = path.join(dir, n + ".mjs")
  if (!fs.existsSync(f)) { console.error("falta", n); continue }
  const src = fs.readFileSync(f, "utf8")
  const i = src.indexOf("node: [")
  if (i < 0) { console.error("alias/sin nodo:", n); continue }
  let depth = 0, j = i + 6
  for (; j < src.length; j++) { if (src[j] === "[") depth++; else if (src[j] === "]" && --depth === 0) break }
  const node = eval(src.slice(i + 6, j + 1))
  out[n] = node.map(([tag, a]) => "<" + tag + " " + Object.entries(a).filter(([k]) => k !== "key").map(([k, v]) => `${k}="${v}"`).join(" ") + "/>").join("")
}
let php = "<?php\n// Generado por wordpress/tools/build-icons.cjs (Lucide, licencia ISC). No editar a mano.\nreturn [\n"
for (const [k, v] of Object.entries(out)) php += `  '${k}' => '${v.replace(/'/g, "\\'")}',\n`
php += "];\n"
fs.writeFileSync(path.resolve(__dirname, "../boxex-core/inc/icons.php"), php)
console.log("icons:", Object.keys(out).length)
