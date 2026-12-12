<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$cards = [
    ['Total Buku',       $metrics['books'],   'bi-journal-bookmark', 'primary'],
    ['Anggota',          $metrics['members'], 'bi-people',           'success'],
    ['Sedang Dipinjam',  $metrics['active'],  'bi-arrow-left-right', 'warning'],
    ['Terlambat',        $metrics['overdue'], 'bi-alarm',            'danger'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $value, $icon, $color]): ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small"><?= esc($label) ?></div><div class="fs-3 fw-bold"><?= (int) $value ?></div></div>
                    <i class="bi <?= $icon ?> fs-1 text-<?= $color ?> opacity-75"></i>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between">
        <strong>Transaksi terbaru</strong>
        <a href="<?= site_url('admin/peminjaman') ?>" class="small">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($latest as $loan): ?>
                <tr>
                    <td><?= esc($loan['member_name']) ?></td>
                    <td><?= esc($loan['book_title']) ?></td>
                    <td><?= esc($loan['due_date']) ?></td>
                    <td><?= view('admin/loans/_status', ['loan' => $loan]) ?></td>
                </tr>
            <?php endforeach ?>
            <?php if ($latest === []): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
