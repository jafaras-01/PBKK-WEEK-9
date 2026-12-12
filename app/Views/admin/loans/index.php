<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <div class="btn-group" role="group" aria-label="Filter status">
        <a href="<?= site_url('admin/peminjaman') ?>" class="btn btn-outline-secondary <?= $status === '' ? 'active' : '' ?>">Semua</a>
        <a href="<?= site_url('admin/peminjaman?status=borrowed') ?>" class="btn btn-outline-secondary <?= $status === 'borrowed' ? 'active' : '' ?>">Dipinjam</a>
        <a href="<?= site_url('admin/peminjaman?status=returned') ?>" class="btn btn-outline-secondary <?= $status === 'returned' ? 'active' : '' ?>">Dikembalikan</a>
    </div>
    <a href="<?= site_url('admin/peminjaman/baru') ?>" class="btn btn-pk"><i class="bi bi-plus-lg me-1"></i>Peminjaman Baru</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Jatuh tempo</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $loan): ?>
                <tr>
                    <td><?= esc($loan['member_name']) ?><div class="small text-muted">@<?= esc($loan['username']) ?></div></td>
                    <td><?= esc($loan['book_title']) ?></td>
                    <td><?= esc($loan['loan_date']) ?></td>
                    <td><?= esc($loan['due_date']) ?></td>
                    <td><?= view('admin/loans/_status', ['loan' => $loan]) ?></td>
                    <td class="text-end">
                        <?php if ($loan['status'] === 'borrowed'): ?>
                            <form action="<?= site_url('admin/peminjaman/kembali/' . (int) $loan['id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success" type="submit">Tandai kembali</button>
                            </form>
                        <?php else: ?>
                            <span class="small text-muted"><?= esc($loan['return_date']) ?></span>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if ($loans === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>

<?= $this->endSection() ?>
