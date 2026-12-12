<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="hero p-4 p-md-5 mb-4">
    <h1 class="display-6 fw-bold">Temukan buku berikutnya</h1>
    <p class="mb-4 text-white-50">Telusuri koleksi perpustakaan, lihat ketersediaan stok, dan pinjam langsung secara online.</p>
    <form class="row g-2" method="get" action="<?= site_url('/') ?>">
        <div class="col-md-6">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Judul, penulis, atau ISBN" maxlength="100">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $categoryId === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-pk" type="submit"><i class="bi bi-search me-1"></i>Cari</button></div>
    </form>
</div>

<?php if ($books === []): ?>
    <div class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Tidak ada buku yang cocok.</div>
<?php else: ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($books as $book): ?>
            <div class="col">
                <a href="<?= site_url('buku/' . (int) $book['id']) ?>" class="text-decoration-none text-dark">
                    <div class="card book-card h-100">
                        <?= view('partials/cover', ['book' => $book]) ?>
                        <div class="card-body">
                            <span class="badge text-bg-light mb-1"><?= esc($book['category_name'] ?? 'Umum') ?></span>
                            <h2 class="h6 mb-1"><?= esc($book['title']) ?></h2>
                            <div class="small text-muted"><?= esc($book['author']) ?></div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0">
                            <?php if ((int) $book['stock'] > 0): ?>
                                <span class="badge text-bg-success">Tersedia: <?= (int) $book['stock'] ?></span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Habis</span>
                            <?php endif ?>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach ?>
    </div>
    <div class="mt-4"><?= $pager->links() ?></div>
<?php endif ?>

<?= $this->endSection() ?>
