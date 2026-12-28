<?php

declare(strict_types=1);

$pdo = new PDO('sqlite:/data/site.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("
    CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, username VARCHAR(50) NOT NULL UNIQUE COLLATE NOCASE, password VARCHAR(255) NOT NULL);
    CREATE TABLE posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
        content VARCHAR(140) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    );
");

// Nobody can log in as these three: their password is not the hash of anything.
$people = ['marta_r', 'diego.b', 'ana'];
$user = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
foreach ($people as $name) $user->execute([$name, '!']);
$user->execute(['invitado', password_hash('mini-twitter', PASSWORD_DEFAULT)]);

$posts = [
    [1, '¿Alguien tiene los apuntes de bases de datos del martes?', 26 * 60],
    [3, 'Yo. Te los paso si me explicas los JOIN.', 25 * 60],
    [2, 'Tres horas buscando el error y era un punto y coma.', 5 * 60],
    [3, 'Ese punto y coma nos ha pasado a todos <3', 4 * 60 + 40],
    [1, 'Hoy entregamos. Si el servidor se cae, no fui yo.', 35],
];
$post = $pdo->prepare('INSERT INTO posts (user_id, content, created_at) VALUES (?, ?, ?)');
foreach ($posts as [$who, $text, $ago]) $post->execute([$who, $text, gmdate('Y-m-d H:i:s', time() - $ago * 60)]);
