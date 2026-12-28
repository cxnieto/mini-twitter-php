<?php

declare(strict_types=1);

const MONTHS = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

function post_date(string $created): string
{
    $when = new DateTimeImmutable($created);

    return $when->format('j ') . MONTHS[(int) $when->format('n') - 1] . $when->format(' Y, H:i');
}

function show_posts(array $posts, string $empty): void
{
    if (!$posts) {
        echo '<p class="empty">' . htmlspecialchars($empty) . '</p>';
        return;
    }

    foreach ($posts as $post): ?>

    <article class="post">

        <span class="initial" style="--hue: <?= crc32($post['username']) % 360 ?>" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($post['username'], 0, 1))) ?></span>

        <div>

            <p class="who"><strong>@<?= htmlspecialchars($post['username']) ?></strong> <time><?= post_date($post['created_at']) ?></time></p>

            <p class="said"><?= htmlspecialchars($post['content']) ?></p>

            <?php if (($_SESSION['user_id'] ?? null) === (int) $post['user_id']): ?>

                <form class="delete-form" action="delete_post.php" method="POST" onsubmit="return confirm('¿Borrar este tuit? No se puede recuperar.')">

                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
                    <button class="delete-btn" type="submit">Borrar</button>

                </form>

            <?php endif; ?>

        </div>

    </article>

    <?php endforeach;
}
