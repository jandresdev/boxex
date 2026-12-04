/**
 * Exporta los datos del sitio Next.js (lib/*.ts) a JSON para sembrar WordPress.
 * Uso (desde la raíz del repo): node wordpress/tools/export-data.cjs
 */
const fs = require("fs")
const path = require("path")
const vm = require("vm")
const ts = require("typescript")

const root = path.resolve(__dirname, "../..")
const cache = {}
const icons = new Proxy({}, { get: (_, n) => (n === "__esModule" ? false : String(n)) })

function load(file) {
  if (cache[file]) return cache[file].exports
  const src = fs.readFileSync(file, "utf8")
  const js = ts.transpileModule(src, { compilerOptions: { module: ts.ModuleKind.CommonJS, target: ts.ScriptTarget.ES2020 } }).outputText
  const mod = { exports: {} }
  cache[file] = mod
  const req = (id) => {
    if (id === "lucide-react") return icons
    if (id.startsWith("@/")) return load(path.join(root, id.slice(2) + ".ts"))
    throw new Error("import no soportado: " + id + " en " + file)
  }
  vm.runInNewContext(js, { module: mod, exports: mod.exports, require: req, encodeURIComponent, URL, Date, console })
  return mod.exports
}

const lib = (n) => load(path.join(root, "lib", n + ".ts"))
const out = {
  home: lib("home-data"),
  pages: lib("pages-data"),
  contact: lib("contact-data"),
  condiciones: lib("condiciones-data"),
  legal: lib("legal-documents"),
  heroSlides: lib("hero-slides"),
  pickup: lib("pickup-data"),
  aliados: lib("aliados-data"),
  encuesta: lib("encuesta-data"),
  pagos: lib("pagos-data"),
}
// Las funciones no se serializan (isStepValid, toPayload...).
const target = path.join(root, "wordpress/boxex-core/defaults/data.json")
fs.writeFileSync(target, JSON.stringify(out, null, 1))
console.log("OK", target, fs.statSync(target).size, "bytes;", Object.keys(out).map((k) => k + ":" + Object.keys(out[k]).length).join(" "))
