<?php

declare(strict_types=1);

session_start();

require_once 'config/connection.php';

$stmt = $pdo->query(
    "SELECT posts.id, posts.content, posts.created_at, posts.user_id, users.username
    FROM posts INNER JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC"
);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'config/header.php';

?>

<h2>Feed</h2>

<?php foreach ($posts as $post): ?>

    <div class="post">

        <strong>@<?= htmlspecialchars($post['username']) ?></strong>

        <p><?= htmlspecialchars($post['content']) ?></p>

        <small><?= $post['created_at'] ?></small>

        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === (int) $post['user_id']): ?>

            <a
                class="delete-btn"
                href="delete_post.php?id=<?= $post['id'] ?>"
                onclick="return confirm('¿Seguro que deseas borrar este tuit?')">
                Borrar
            </a>

        <?php endif; ?>

    </div>

<?php endforeach; ?>

<?php include 'config/footer.php'; ?>
