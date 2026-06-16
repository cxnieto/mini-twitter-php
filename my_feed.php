<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

require_once 'config/connection.php';

$stmt = $pdo->prepare(
    "SELECT posts.id, posts.content, posts.created_at, posts.user_id, users.username
    FROM posts INNER JOIN users ON posts.user_id = users.id
    WHERE posts.user_id = ?
    ORDER BY posts.created_at DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'config/header.php';

?>

<h2>My Feed</h2>

<?php foreach ($posts as $post): ?>

    <div class="post">

        <strong>@<?= htmlspecialchars($post['username']) ?></strong>

        <p><?= htmlspecialchars($post['content']) ?></p>

        <small><?= $post['created_at'] ?></small>

        <a
            class="delete-btn"
            href="delete_post.php?id=<?= $post['id'] ?>"
            onclick="return confirm('¿Seguro que deseas borrar este tuit?')">
            Borrar
        </a>

    </div>

<?php endforeach; ?>

<?php include 'config/footer.php'; ?>
