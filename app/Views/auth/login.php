<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Masuk</h1>
                <p class="text-muted small mb-4">Gunakan akun anggota atau admin.</p>
                <form action="<?= site_url('login') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-pk w-100" type="submit">Masuk</button>
                </form>
                <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="<?= site_url('daftar') ?>">Daftar</a></p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
