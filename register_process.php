<?php

declare(strict_types=1);

require_once 'config/session.php';

require_post();

require_once 'config/connection.php';

$username = posted('username');
$password = posted('password');
$password2 = posted('password2');

if ($username === '' || $password === '' || $password2 === '') {

    header("Location: register.php?error=empty");
    exit();
}

if (mb_strlen($username) > 20) {

    header("Location: register.php?error=long");
    exit();
}

if ($password !== $password2) {

    header("Location: register.php?error=mismatch");
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO users (username, password) VALUES (?, ?)"
);

// The database decides, because two people can ask for the same name at once.
try {

    $stmt->execute([$username, $hash]);
} catch (PDOException $e) {

    if ($e->getCode() !== '23000') {
        throw $e;
    }

    header("Location: register.php?error=exists");
    exit();
}

log_in((int) $pdo->lastInsertId(), $username);

header("Location: feed.php");
exit();
