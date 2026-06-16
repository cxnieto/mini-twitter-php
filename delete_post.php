<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

require_once 'config/connection.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "DELETE FROM posts WHERE id = ? AND user_id = ?"
);

$stmt->execute([$id, $_SESSION['user_id']]);

header("Location: feed.php");
exit();
