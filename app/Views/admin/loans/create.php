<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm" style="max-width:560px">
    <div class="card-body">
        <form action="<?= site_url('admin/peminjaman') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="user_id">Anggota</label>
                <select class="form-select" id="user_id" name="user_id" required>
                    <option value="">— Pilih anggota —</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= (int) $m['id'] ?>" <?= (string) old('user_id') === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['full_name']) ?> (@<?= esc($m['username']) ?>)</option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="book_id">Buku <small class="text-muted">(hanya yang stoknya tersedia)</small></label>
                <select class="form-select" id="book_id" name="book_id" required>
                    <option value="">— Pilih buku —</option>
                    <?php foreach ($books as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= (string) old('book_id') === (string) $b['id'] ? 'selected' : '' ?>><?= esc($b['title']) ?> (stok <?= (int) $b['stock'] ?>)</option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="days">Lama pinjam (hari)</label>
                <input class="form-control" id="days" name="days" type="number" min="1" max="30" value="<?= esc((string) old('days', '7')) ?>" required>
            </div>
            <button class="btn btn-pk" type="submit">Simpan</button>
            <a href="<?= site_url('admin/peminjaman') ?>" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
