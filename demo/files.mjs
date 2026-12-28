import { execFileSync } from 'node:child_process'
import { readFileSync } from 'node:fs'
import { fileURLToPath } from 'node:url'

const root = fileURLToPath(new URL('..', import.meta.url))
const read = path => readFileSync(`${root}/${path}`, 'utf8')

/** The project as it is in the repository, with the connection of the demo. */
export function files() {
  const list = execFileSync('git', ['-C', root, 'ls-files', '*.php', '*.css', '*.js'], { encoding: 'utf8' }).trim().split('\n')
  const all = Object.fromEntries(list.filter(f => !f.startsWith('demo/')).map(f => [f, read(f)]))
  return { ...all, 'config/connection.php': read('demo/connection.php'), 'demo/setup.php': read('demo/setup.php') }
}
