<?php
$tabs = [
    'dashboard' => ['admin/index.php', 'Dashboard'],
    'books'     => ['admin/books.php', 'Books'],
    'genres'    => ['admin/taxonomy.php?type=genres', 'Genres'],
    'tropes'    => ['admin/taxonomy.php?type=tropes', 'Tropes'],
    'users'     => ['admin/users.php', 'Users'],
    'reviews'   => ['admin/reviews.php', 'Reviews'],
];
?>
<nav class="admin-tabs" aria-label="Admin sections">
    <?php foreach ($tabs as $key => [$path, $label]): ?>
        <a href="<?= e(url($path)) ?>"<?= ($adminTab ?? '') === $key ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
