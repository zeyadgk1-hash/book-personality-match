<?php
/** Vars: $pager (from paginate()), $path (e.g. 'books.php'), $query (array of active filters). */
if ($pager['pages'] > 1):
    $link = function (int $p) use ($path, $query) {
        $q = array_filter($query, function ($v) { return $v !== '' && $v !== 0 && $v !== null; });
        $q['page'] = $p;
        return url($path) . '?' . http_build_query($q);
    };
    $cur = $pager['page'];
    $last = $pager['pages'];
    $from = max(1, $cur - 2);
    $to = min($last, $cur + 2);
?>
<nav class="pagination" aria-label="Pagination">
    <?php if ($cur > 1): ?><a href="<?= e($link($cur - 1)) ?>" rel="prev">&larr; Prev</a><?php endif; ?>
    <?php if ($from > 1): ?><a href="<?= e($link(1)) ?>">1</a><?php if ($from > 2): ?><span class="gap">…</span><?php endif; ?><?php endif; ?>
    <?php for ($p = $from; $p <= $to; $p++): ?>
        <?php if ($p === $cur): ?><span class="current" aria-current="page"><?= $p ?></span>
        <?php else: ?><a href="<?= e($link($p)) ?>"><?= $p ?></a><?php endif; ?>
    <?php endfor; ?>
    <?php if ($to < $last): ?><?php if ($to < $last - 1): ?><span class="gap">…</span><?php endif; ?><a href="<?= e($link($last)) ?>"><?= $last ?></a><?php endif; ?>
    <?php if ($cur < $last): ?><a href="<?= e($link($cur + 1)) ?>" rel="next">Next &rarr;</a><?php endif; ?>
</nav>
<?php endif; ?>
