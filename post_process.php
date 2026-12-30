<?php

declare(strict_types=1);

require_once 'config/session.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

require_post();

require_once 'config/connection.php';

$content = posted('content');
$user_id = $_SESSION['user_id'];

if ($content === '') {

    header("Location: create_tuit.php");
    exit();
}

if (mb_strlen($content) > 140) {

    $_SESSION['draft'] = $content;

    header("Location: create_tuit.php?error=long");
    exit();
}

$stmt = $pdo->prepare(
    "INSERT INTO posts (user_id, content) VALUES (?, ?)"
);

$stmt->execute([$user_id, $content]);

header("Location: feed.php");
exit();
