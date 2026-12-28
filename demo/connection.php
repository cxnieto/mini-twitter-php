<?php

declare(strict_types=1);

// Only for the demo: the same tables in a SQLite file, because MySQL does not run in a browser.
$pdo = new PDO('sqlite:/data/site.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');
