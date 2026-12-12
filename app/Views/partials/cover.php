<?php
/** @var array $book @var bool $small */
$small = $small ?? false;
$cls   = $small ? 'cover-sm' : 'cover';
$phCls = $small ? 'cover-ph-sm' : 'cover-ph';
?>
<?php if (! empty($book['cover'] ?? $book['book_cover'] ?? null)): ?>
    <img src="<?= base_url('uploads/covers/' . esc(basename($book['cover'] ?? $book['book_cover']), 'url')) ?>" class="<?= $cls ?>" alt="Cover <?= esc($book['title'] ?? $book['book_title'] ?? '') ?>" loading="lazy">
<?php else: ?>
    <div class="<?= $phCls ?>" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($book['title'] ?? $book['book_title'] ?? '?', 0, 1))) ?></div>
<?php endif ?>
