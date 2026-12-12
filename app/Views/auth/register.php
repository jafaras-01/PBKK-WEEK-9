<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Daftar Anggota</h1>
                <form action="<?= site_url('daftar') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="full_name">Nama lengkap</label>
                        <input class="form-control" id="full_name" name="full_name" value="<?= esc(old('full_name')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password <small class="text-muted">(min. 8 karakter)</small></label>
                        <input class="form-control" id="password" type="password" name="password" autocomplete="new-password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="passconf">Ulangi password</label>
                        <input class="form-control" id="passconf" type="password" name="passconf" autocomplete="new-password" required>
                    </div>
                    <button class="btn btn-pk w-100" type="submit">Buat akun</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
