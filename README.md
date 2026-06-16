# Mini Twitter (PHP)

A minimal Twitter-like microblogging app: register/login, post 140-character "tuits", view a global feed and your own feed, and delete your posts.

**Tech:** PHP 8 (PDO), MySQL/MariaDB, vanilla JS.

## Setup

1. Create the database and tables:
   ```bash
   mysql -u root < setup.sql
   ```
2. Place the project in your web root (XAMPP `htdocs/`) and start Apache + MySQL.
3. Open `index.php` in the browser.

DB connection defaults (localhost, user `root`, no password, database `mini_twitter`) are in `config/connection.php`.
