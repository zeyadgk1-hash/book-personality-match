<?php
$u         = current_user();
$active    = $active ?? '';
$pageTitle = $pageTitle ?? '';
$navLink = function (string $key, string $path, string $label) use ($active) {
    $cls = $active === $key ? ' class="active" aria-current="page"' : '';
    return '<a href="' . e(url($path)) . '"' . $cls . '>' . e($label) . '</a>';
};
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle !== '' ? $pageTitle . ' · ' . APP_NAME : APP_NAME . ' – find books that fit your reading personality') ?></title>
    <meta name="description" content="Answer a few questions about your reading taste and get book recommendations matched to your personality.">
    <script>
        (function () {
            try { var t = localStorage.getItem('bm-theme'); if (t) document.documentElement.setAttribute('data-theme', t); } catch (e) {}
            document.documentElement.classList.add('js');
        })();
    </script>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <span class="brand-mark" aria-hidden="true">B</span>
            <span class="brand-name"><?= e(APP_NAME) ?></span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
            <span class="sr-only">Toggle menu</span>
            <span class="bars" aria-hidden="true"></span>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Main navigation">
            <?= $navLink('home', 'index.php', 'Home') ?>
            <?= $navLink('books', 'books.php', 'Browse books') ?>
            <?php if ($u): ?>
                <?= $navLink('quiz', 'quiz.php', 'Quiz') ?>
                <?= $navLink('matches', 'recommendations.php', 'My matches') ?>
                <?php if ($u['role'] === 'admin'): ?>
                    <?= $navLink('admin', 'admin/index.php', 'Admin') ?>
                <?php endif; ?>
            <?php endif; ?>

            <span class="nav-spacer"></span>

            <button type="button" class="icon-btn" data-theme-toggle aria-label="Switch between light and dark theme" title="Toggle theme">
                <span aria-hidden="true">◐</span>
            </button>

            <?php if ($u): ?>
                <?= $navLink('profile', 'profile.php', $u['name']) ?>
                <form class="inline-form" method="post" action="<?= e(url('logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-ghost btn-sm">Log out</button>
                </form>
            <?php else: ?>
                <?= $navLink('login', 'login.php', 'Log in') ?>
                <a class="btn btn-primary btn-sm" href="<?= e(url('register.php')) ?>">Sign up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="main">
    <?php $flashes = pull_flashes(); if ($flashes): ?>
        <div class="container flash-stack">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>">
                    <span><?= e($f['msg']) ?></span>
                    <button type="button" class="alert-close" data-dismiss aria-label="Dismiss message">×</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
