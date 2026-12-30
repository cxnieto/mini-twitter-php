<?php

declare(strict_types=1);

require_once __DIR__ . '/session.php';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Twitter</title>
    <link rel="stylesheet" href="Style/style.css">
</head>

<body>

    <header>

        <nav>

            <a class="brand" href="feed.php">Mini Twitter</a>

            <div class="nav-links">

                <a href="feed.php">Inicio</a>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <a href="my_feed.php">Mis tuits</a>
                    <form action="logout.php" method="POST"><?= csrf_field() ?><button type="submit">Salir</button></form>
                    <a class="write" href="create_tuit.php">Escribir</a>

                <?php else: ?>

                    <a href="index.php">Entrar</a>
                    <a class="write" href="register.php">Crear cuenta</a>

                <?php endif; ?>

            </div>

        </nav>

    </header>

    <main>
