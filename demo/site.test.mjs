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

test('what a form can get wrong is explained, and nothing written is lost', async () => {
  const site = await open()
  const get = path => site.request({ path }), post = async (path, from, values) => site.request({ method: 'POST', path, body: form({ csrf: token(await get(from)), ...values }) })
  const join = async username => (await post('register_process.php', 'register.php', { username, password: 'clave-larga', password2: 'clave-larga' })).headers.location
  assert.equal(await join('x'.repeat(21)), 'register.php?error=long')
  assert.equal(await join('ANA'), 'register.php?error=exists')
  assert.equal(await join('eva'), 'feed.php')

  const write = content => post('post_process.php', 'create_tuit.php', { content })
  assert.equal((await write('0')).headers.location, 'feed.php')
  assert.equal((await write(`${'a'.repeat(69)}\r\n${'b'.repeat(70)}`)).headers.location, 'feed.php')
  assert.equal((await write('😀'.repeat(140))).headers.location, 'feed.php')
  assert.equal((await write('largo '.repeat(30))).headers.location, 'create_tuit.php?error=long')
  assert.match((await site.request({ path: 'create_tuit.php', query: 'error=long' })).body, /pasa de 140[\s\S]*largo largo/)
  const list = await site.request({ method: 'POST', path: 'post_process.php', body: `csrf=${token(await get('create_tuit.php'))}&content[]=x` })
  assert.equal(list.headers.location, 'create_tuit.php')
  assert.equal((await get('my_feed.php')).body.match(/<article/g).length, 3)
})

test('another page cannot log you out with a link', async () => {
  const site = await open()
  const get = path => site.request({ path }), post = async (path, from, values = {}) => site.request({ method: 'POST', path, body: form({ csrf: token(await get(from)), ...values }) })
  await post('login_process.php', 'index.php', { username: 'invitado', password: 'mini-twitter' })
  await get('logout.php')
  assert.equal((await get('my_feed.php')).status, 200)
  await post('logout.php', 'my_feed.php')
  assert.equal((await get('my_feed.php')).headers.location, 'index.php')
})
