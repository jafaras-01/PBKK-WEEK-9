<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = $book !== null;
$action = $isEdit ? site_url('admin/buku/update/' . (int) $book['id']) : site_url('admin/buku');
$val    = static fn (string $key): string => (string) old($key, $book[$key] ?? '');
?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="isbn">ISBN</label>
                    <input class="form-control" id="isbn" name="isbn" value="<?= esc($val('isbn')) ?>" maxlength="20" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="title">Judul</label>
                    <input class="form-control" id="title" name="title" value="<?= esc($val('title')) ?>" maxlength="200" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="author">Penulis</label>
                    <input class="form-control" id="author" name="author" value="<?= esc($val('author')) ?>" maxlength="120" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="publisher">Penerbit</label>
                    <input class="form-control" id="publisher" name="publisher" value="<?= esc($val('publisher')) ?>" maxlength="120">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="category_id">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">— Tanpa kategori —</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int) $c['id'] ?>" <?= $val('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="year">Tahun terbit</label>
                    <input class="form-control" id="year" name="year" type="number" min="1000" max="2100" value="<?= esc($val('year')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="stock">Stok</label>
                    <input class="form-control" id="stock" name="stock" type="number" min="0" max="10000" value="<?= esc($val('stock') !== '' ? $val('stock') : '1') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3" maxlength="2000"><?= esc($val('description')) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="cover">Cover <small class="text-muted">(JPG/PNG/WEBP, maks. 2 MB)</small></label>
                    <input class="form-control" id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp">
                    <?php if ($isEdit && $book['cover']): ?>
                        <div class="form-text">Kosongkan jika tidak ingin mengganti cover saat ini.</div>
                    <?php endif ?>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-3">
                    <?php if ($isEdit && $book['cover']): ?>
                        <div><div class="small text-muted mb-1">Cover saat ini</div><?= view('partials/cover', ['book' => $book, 'small' => true]) ?></div>
                    <?php endif ?>
                    <div id="previewBox" class="d-none"><div class="small text-muted mb-1">Pratinjau</div><img id="preview" class="cover-sm" alt="Pratinjau cover"></div>
                </div>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <button class="btn btn-pk" type="submit">Simpan</button>
                <a href="<?= site_url('admin/buku') ?>" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('cover').addEventListener('change', (e) => {
    const file = e.target.files[0];
    const box = document.getElementById('previewBox');
    if (!file || !file.type.startsWith('image/')) { box.classList.add('d-none'); return; }
    document.getElementById('preview').src = URL.createObjectURL(file);
    box.classList.remove('d-none');
});
</script>

<?= $this->endSection() ?>
