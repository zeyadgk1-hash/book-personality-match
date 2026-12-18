<?php
/** Vars: $result ['items','pager'], $filters, $path. Used by books.php and by the JSON API. */
$pager = $result['pager'];
?>
<p class="results-count"><?= (int) $pager['total'] ?> book<?= $pager['total'] === 1 ? '' : 's' ?> found</p>

<?php if (!$result['items']): ?>
    <div class="empty">
        <p>No books match your search. Try a different word or clear the filters.</p>
    </div>
<?php else: ?>
    <div class="book-grid">
        <?php foreach ($result['items'] as $book): partial('partials/book_card', ['book' => $book]); endforeach; ?>
    </div>
<?php endif; ?>

<?php partial('partials/pagination', ['pager' => $pager, 'path' => $path, 'query' => $filters]); ?>
