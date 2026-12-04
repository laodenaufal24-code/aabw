<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Ubah Password Pengguna</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item"><a href="<?= site_url('users') ?>">Pengguna</a></div>
            <div class="breadcrumb-item">Ubah Password</div>
        </div>
    </div>

    <div class="section-body">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card card-warning">
                    <div class="card-header">
                        <h4><i class="fas fa-key"></i> Atur Password Baru</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            Mengatur ulang password untuk user: <strong><?= esc($user->username) ?></strong> (<?= esc($user->email) ?>)
                        </div>

                        <form action="<?= site_url('users/setpassword') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $user->id ?>">

                            <div class="form-group">
                                <label class="font-weight-bold">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required placeholder="Minimal 8 karakter">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="pass_confirm" required placeholder="Ulangi password baru">
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-warning btn-block">
                                    <i class="fas fa-check-circle"></i> Perbarui Password
                                </button>
                                <a href="<?= site_url('users') ?>" class="btn btn-secondary btn-block">
                                    <i class="fas fa-arrow-left"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
