<?php /** @var array $book  @var string|null $size */ ?>
<div class="cover<?= isset($size) ? ' cover-' . e($size) : '' ?>" style="<?= e(cover_style($book['cover_color'])) ?>" aria-hidden="true">
    <span class="cover-title"><?= e($book['title']) ?></span>
    <span class="cover-author"><?= e($book['author']) ?></span>
</div>
