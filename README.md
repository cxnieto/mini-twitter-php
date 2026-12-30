# Mini Twitter (PHP)

A minimal Twitter-like microblogging app: register/login, post 140-character "tuits", view a global feed and your own feed, and delete your posts.

![The feed with posts from three people](docs/feed.png)

**[Try it in your browser](https://christian-nieto.vercel.app/mini-twitter/index.html)**, with its real PHP and nothing to install.

**Tech:** PHP 8 (PDO), MySQL/MariaDB, vanilla JS.

## Setup

1. Create the database and tables:
   ```bash
   mysql -u root < setup.sql
   ```
2. Place the project in your web root (XAMPP `htdocs/`) and start Apache + MySQL.
3. Open `index.php` in the browser.

DB connection defaults (localhost, user `root`, no password, database `mini_twitter`) are in `config/connection.php`.

## The demo in the browser

[`demo/`](demo) runs these same PHP files with [php-wasm](https://github.com/seanmorris/php-wasm) (Apache-2.0), PHP 8.4 compiled to WebAssembly. There is no server, so three things change, all in memory: the connection uses SQLite and not MySQL, the tables start with a few invented posts, and `exit` becomes an exception, because in the browser it would close PHP before its headers are read. What a visitor writes stays in their browser.

```bash
cd demo
npm install
npm test
npm run build   # writes demo/dist, to be served by any web server
```

## Security

- Passwords are hashed with `password_hash` and every query is prepared.
- Every form carries a CSRF token. Posts are deleted, and the session is closed, with POST and not with a link.
- The session id changes after logging in, and its cookie is `HttpOnly` and `SameSite=Lax`.
- Text is stored as written and escaped when it is printed.
