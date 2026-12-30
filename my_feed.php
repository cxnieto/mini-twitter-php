<?php

declare(strict_types=1);

require_once 'config/session.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

require_once 'config/connection.php';

$stmt = $pdo->prepare(
    "SELECT posts.id, posts.content, posts.created_at, posts.user_id, users.username
    FROM posts INNER JOIN users ON posts.user_id = users.id
    WHERE posts.user_id = ?
    ORDER BY posts.created_at DESC, posts.id DESC LIMIT 100"
);

$stmt->execute([$_SESSION['user_id']]);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'config/posts.php';
include 'config/header.php';

?>

<h1>Mis tuits</h1>

<?php show_posts($posts, 'Aún no has escrito nada. Tu primer tuit aparecerá aquí.'); ?>

<?php include 'config/footer.php'; ?>
