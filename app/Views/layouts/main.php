<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'PerpusKu') ?> · PerpusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-pk">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>"><i class="bi bi-book-half me-1"></i>PerpusKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Katalog</a></li>
                <?php if (session('isLoggedIn')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('saya') ?>">Pinjaman Saya</a></li>
                <?php endif ?>
                <?php if (session('role') === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dashboard') ?>">Panel Admin</a></li>
                <?php endif ?>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <?php if (session('isLoggedIn')): ?>
                    <span class="text-white-50 small"><i class="bi bi-person-circle me-1"></i><?= esc(session('fullName')) ?></span>
                    <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-outline-light btn-sm" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="btn btn-pk btn-sm" href="<?= site_url('daftar') ?>">Daftar</a>
                <?php endif ?>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="text-center text-muted small py-4">&copy; <?= date('Y') ?> PerpusKu · Dibangun dengan CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
