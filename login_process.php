<?php

declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    exit();
}

require_once 'config/connection.php';

$username = htmlspecialchars(trim($_POST['username'] ?? ''));
$password = trim($_POST['password'] ?? '');

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username = ?"
);

$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    header("Location: feed.php");
    exit();
}

header("Location: index.php?error=1");
exit();
