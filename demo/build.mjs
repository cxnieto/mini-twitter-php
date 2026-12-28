// node build.mjs [folder]: the page, the project and the parts of PHP that it needs. Nothing is compiled here.
import { cpSync, mkdirSync, readdirSync, readFileSync, writeFileSync } from 'node:fs'
import { files } from './files.mjs'

const out = process.argv[2] ?? 'dist', lib = new URL('node_modules/', import.meta.url).pathname
const copy = (from, to) => { mkdirSync(`${out}/${to}`.replace(/\/[^/]+$/, ''), { recursive: true }); cpSync(from, `${out}/${to}`) }

for (const f of ['index.html', 'shell.js', 'php.js', 'sw.js', 'site.mjs']) copy(new URL(f, import.meta.url).pathname, f)
writeFileSync(`${out}/files.json`, JSON.stringify(files()))

const engine = readFileSync(`${lib}php-wasm/php8.4-web.mjs`, 'utf8')
const keep = f => /^(PhpWeb|PhpWebBase|PhpBase|OutputBuffer|_Event|fsOps|idbfsSync|resolveDependencies|webTransactions|php8\.4-web)\.mjs$|^(LICENSE|NOTICE)$/.test(f) || (f.endsWith('.wasm') && engine.includes(f))
for (const f of readdirSync(`${lib}php-wasm`).filter(keep)) copy(`${lib}php-wasm/${f}`, `php-wasm/${f}`)
for (const name of ['php-wasm-sqlite', 'php-wasm-mbstring']) {
  for (const f of readdirSync(`${lib}${name}`).filter(f => /^(8\.4\.mjs|php8\.4-.*|lib.*|LICENSE|NOTICE)$/.test(f))) copy(`${lib}${name}/${f}`, `${name}/${f}`)
}
