<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h4 mb-3">Pinjaman Saya</h1>

<?php if ($loans === []): ?>
    <div class="text-center text-muted py-5">Belum ada riwayat peminjaman. <a href="<?= site_url('/') ?>">Jelajahi katalog</a>.</div>
<?php else: ?>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Buku</th><th>Dipinjam</th><th>Jatuh tempo</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($loans as $loan): ?>
                <?php $overdue = $loan['status'] === 'borrowed' && $loan['due_date'] < date('Y-m-d'); ?>
                <tr>
                    <td><?= esc($loan['book_title']) ?></td>
                    <td><?= esc($loan['loan_date']) ?></td>
                    <td><?= esc($loan['due_date']) ?></td>
                    <td>
                        <?php if ($loan['status'] === 'returned'): ?>
                            <span class="badge text-bg-secondary">Dikembalikan <?= esc($loan['return_date']) ?></span>
                        <?php elseif ($overdue): ?>
                            <span class="badge text-bg-danger">Terlambat</span>
                        <?php else: ?>
                            <span class="badge text-bg-primary">Dipinjam</span>
                        <?php endif ?>
                    </td>
                    <td class="text-end">
                        <?php if ($loan['status'] === 'borrowed'): ?>
                            <form action="<?= site_url('saya/kembali/' . (int) $loan['id']) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-primary" type="submit">Kembalikan</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div></div>
<?php endif ?>

<?= $this->endSection() ?>
