<?php

declare(strict_types=1);

require_once 'config/session.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

$draft = $_SESSION['draft'] ?? '';
unset($_SESSION['draft']);

include 'config/header.php';

?>

<h1>¿Qué estás pensando?</h1>

<?php if (($_GET['error'] ?? '') === 'long'): ?>

    <p class="error" role="alert">
        El tuit pasa de 140 caracteres. Recórtalo y vuelve a publicarlo.
    </p>

<?php endif; ?>

<form id="tuit-form" action="post_process.php" method="POST">

    <?= csrf_field() ?>

    <textarea
        id="content"
        name="content"
        aria-label="Tu tuit"
        placeholder="Hasta 140 caracteres"
        rows="4"
        required><?= htmlspecialchars($draft) ?></textarea>

    <p id="counter" aria-live="polite">Te quedan 140</p>

    <button type="submit">
        Publicar
    </button>

</form>

<script src="js/script.js"></script>

<?php include 'config/footer.php'; ?>
