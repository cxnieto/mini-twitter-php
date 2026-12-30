<?php

declare(strict_types=1);

require_once 'config/session.php';

if (isset($_SESSION['user_id'])) {

    header("Location: feed.php");
    exit();
}

include 'config/header.php';

?>

<h1>Crear cuenta</h1>

<?php if (isset($_GET['error'])): ?>

    <p class="error" role="alert">

        <?php if ($_GET['error'] === 'exists'): ?>
            Ese usuario ya existe. Prueba con otro.
        <?php elseif ($_GET['error'] === 'mismatch'): ?>
            Las contraseñas no son iguales.
        <?php elseif ($_GET['error'] === 'long'): ?>
            El usuario tiene 20 caracteres como máximo.
        <?php elseif ($_GET['error'] === 'empty'): ?>
            Llena los tres campos.
        <?php endif; ?>

    </p>

<?php endif; ?>

<form action="register_process.php" method="POST">

    <?= csrf_field() ?>

    <label for="username">Usuario</label>
    <input type="text" id="username" name="username" maxlength="20" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>

    <label for="password2">Repite la contraseña</label>
    <input type="password" id="password2" name="password2" required>

    <button type="submit">
        Crear cuenta
    </button>

</form>

<div class="buttons">
    ¿Ya tienes cuenta? <a href="index.php">Entra</a>
</div>

<?php include 'config/footer.php'; ?>
