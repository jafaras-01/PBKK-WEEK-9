<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?> · Admin PerpusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<?php $seg = service('uri')->getSegment(2); ?>
<div id="wrapper">
    <aside id="sidebar" class="p-3">
        <a href="<?= site_url('admin/dashboard') ?>" class="d-block text-white fw-bold fs-5 text-decoration-none mb-4">
            <i class="bi bi-book-half me-1"></i>PerpusKu <small class="fw-normal text-white-50">admin</small>
        </a>
        <ul class="nav nav-pills flex-column gap-1">
            <li><a class="nav-link <?= in_array($seg, ['', 'dashboard'], true) ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a class="nav-link <?= $seg === 'buku' ? 'active' : '' ?>" href="<?= site_url('admin/buku') ?>"><i class="bi bi-journal-bookmark me-2"></i>Data Buku</a></li>
            <li><a class="nav-link <?= $seg === 'peminjaman' ? 'active' : '' ?>" href="<?= site_url('admin/peminjaman') ?>"><i class="bi bi-arrow-left-right me-2"></i>Peminjaman</a></li>
            <li class="mt-3"><a class="nav-link" href="<?= site_url('/') ?>"><i class="bi bi-globe me-2"></i>Lihat Katalog</a></li>
        </ul>
    </aside>

    <div id="content">
        <nav class="navbar bg-white border-bottom px-3">
            <button class="btn btn-outline-secondary btn-sm" id="toggleSidebar" type="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
            <div class="dropdown ms-auto">
                <a class="text-decoration-none text-dark dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i><?= esc(session('fullName')) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="p-4">
            <h1 class="h4 mb-3"><?= esc($title ?? '') ?></h1>
            <?= $this->include('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<!-- Modal konfirmasi logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form class="modal-content" action="<?= site_url('logout') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-body text-center py-4">
                <p class="mb-3">Yakin ingin keluar?</p>
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal konfirmasi hapus (dipakai ulang oleh semua tombol .js-delete) -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="deleteForm" method="post">
            <?= csrf_field() ?>
            <div class="modal-body py-4">
                <p class="mb-0">Hapus <strong id="deleteLabel"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('toggleSidebar').addEventListener('click', () =>
    document.getElementById('wrapper').classList.toggle('toggled'));

document.querySelectorAll('.js-delete').forEach((btn) => btn.addEventListener('click', () => {
    document.getElementById('deleteForm').action = btn.dataset.action;
    document.getElementById('deleteLabel').textContent = btn.dataset.label;
    bootstrap.Modal.getOrCreateInstance('#deleteModal').show();
}));
</script>
</body>
</html>
