<?php

declare(strict_types=1);

require_once 'config/session.php';

require_once 'config/connection.php';

$stmt = $pdo->query(
    "SELECT posts.id, posts.content, posts.created_at, posts.user_id, users.username
    FROM posts INNER JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC, posts.id DESC LIMIT 100"
);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'config/posts.php';
include 'config/header.php';

?>

<h1>Lo que se está diciendo</h1>

<?php show_posts($posts, 'Todavía no hay tuits. Escribe el primero.'); ?>

<?php include 'config/footer.php'; ?>
