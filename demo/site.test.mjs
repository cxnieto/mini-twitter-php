import assert from 'node:assert/strict'
import { test } from 'node:test'
import { PhpNode } from 'php-wasm/PhpNode'
import mbstring from 'php-wasm-mbstring'
import sqlite from 'php-wasm-sqlite'
import { files } from './files.mjs'
import { Site } from './site.mjs'

const open = kept => Site.open(new PhpNode({ version: '8.4', sharedLibs: [sqlite, mbstring] }), files(), kept)
const token = page => /name="csrf" value="(\w+)"/.exec(page.body)[1]
const form = values => new URLSearchParams(values).toString()

test('the PHP of the project registers, writes, deletes and remembers', async () => {
  const site = await open()
  const get = path => site.request({ path }), post = async (path, from, values) => site.request({ method: 'POST', path, body: form({ csrf: token(await get(from)), ...values }) })
  const feed = await get('feed.php')
  assert.equal(feed.status, 200)
  assert.match(feed.body, /punto y coma nos ha pasado a todos &lt;3/)
  assert.doesNotMatch(feed.body, /Warning|Notice|Fatal|Deprecated/)
  const made = await post('register_process.php', 'register.php', { username: 'eva', password: 'clave-larga', password2: 'clave-larga' })
  assert.equal(made.headers.location, 'feed.php')
  assert.equal((await post('post_process.php', 'create_tuit.php', { content: 'Hola <b>ñ</b>' })).headers.location, 'feed.php')
  const mine = await get('my_feed.php')
  assert.match(mine.body, /Hola &lt;b&gt;ñ&lt;\/b&gt;/)
  assert.doesNotMatch(mine.body, /Warning|Notice|Fatal|Deprecated/)

  const again = await open(await site.keep())
  assert.match((await again.request({ path: 'my_feed.php' })).body, /Hola/)
  const id = /name="id" value="(\d+)"/.exec((await again.request({ path: 'my_feed.php' })).body)[1]
  await again.request({ method: 'POST', path: 'delete_post.php', body: form({ csrf: token(await again.request({ path: 'my_feed.php' })), id }) })
  assert.doesNotMatch((await again.request({ path: 'my_feed.php' })).body, /Hola/)
})

test('a form without its token is refused, and the settings are not a page', async () => {
  const site = await open()
  assert.equal((await site.request({ method: 'POST', path: 'login_process.php', body: form({ username: 'ana', password: '!' }) })).status, 403)
  assert.equal((await site.request({ path: 'config/connection.php' })).status, 404)
})
