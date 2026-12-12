<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2" method="get" action="<?= site_url('admin/buku') ?>">
        <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Cari judul / penulis / ISBN" maxlength="100">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
    </form>
    <a href="<?= site_url('admin/buku/baru') ?>" class="btn btn-pk"><i class="bi bi-plus-lg me-1"></i>Tambah Buku</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th style="width:64px">Cover</th><th>Judul</th><th>ISBN</th><th>Kategori</th><th class="text-center">Stok</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= view('partials/cover', ['book' => $book, 'small' => true]) ?></td>
                    <td><strong><?= esc($book['title']) ?></strong><div class="small text-muted"><?= esc($book['author']) ?></div></td>
                    <td class="small"><?= esc($book['isbn']) ?></td>
                    <td><?= esc($book['category_name'] ?? '-') ?></td>
                    <td class="text-center"><?= (int) $book['stock'] ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= site_url('admin/buku/edit/' . (int) $book['id']) ?>" class="btn btn-sm btn-outline-primary" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger js-delete" aria-label="Hapus"
                                data-action="<?= site_url('admin/buku/hapus/' . (int) $book['id']) ?>"
                                data-label="<?= esc($book['title'], 'attr') ?>"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if ($books === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>

<?= $this->endSection() ?>
