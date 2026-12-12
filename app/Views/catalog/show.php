<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('/') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a>

<div class="card border-0 shadow-sm mt-3">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-3"><?= view('partials/cover', ['book' => $book]) ?></div>
            <div class="col-md-9">
                <span class="badge text-bg-light"><?= esc($book['category_name'] ?? 'Umum') ?></span>
                <h1 class="h3 mt-2"><?= esc($book['title']) ?></h1>
                <p class="text-muted"><?= esc($book['author']) ?></p>

                <dl class="row small mb-3">
                    <dt class="col-sm-3">ISBN</dt><dd class="col-sm-9"><?= esc($book['isbn']) ?></dd>
                    <dt class="col-sm-3">Penerbit</dt><dd class="col-sm-9"><?= esc($book['publisher'] ?? '-') ?></dd>
                    <dt class="col-sm-3">Tahun</dt><dd class="col-sm-9"><?= esc((string) ($book['year'] ?? '-')) ?></dd>
                    <dt class="col-sm-3">Stok</dt><dd class="col-sm-9"><?= (int) $book['stock'] ?> eksemplar</dd>
                </dl>

                <?php if (! empty($book['description'])): ?>
                    <p><?= nl2br(esc($book['description'])) ?></p>
                <?php endif ?>

                <?php if (! session('isLoggedIn')): ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-pk">Masuk untuk meminjam</a>
                <?php elseif ((int) $book['stock'] > 0): ?>
                    <form action="<?= site_url('saya/pinjam/' . (int) $book['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="btn btn-pk" type="submit"><i class="bi bi-bookmark-plus me-1"></i>Pinjam (7 hari)</button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-secondary" disabled>Stok habis</button>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
