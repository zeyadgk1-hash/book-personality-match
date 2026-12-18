<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Something went wrong · Book Personality Match</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
<main class="container narrow center-text section">
    <p class="eyebrow">500</p>
    <h1>Something went wrong</h1>
    <p class="lead">The page could not be loaded. Please try again in a moment.</p>
    <?php if ($hint !== ''): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if ($message !== ''): ?>
        <pre class="debug-box"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php endif; ?>
    <p><a class="btn btn-primary" href="<?= htmlspecialchars(url('index.php'), ENT_QUOTES, 'UTF-8') ?>">Back to home</a></p>
</main>
</body>
</html>
