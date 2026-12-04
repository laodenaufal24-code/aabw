<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Tambah Pengguna Baru</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item"><a href="<?= site_url('users') ?>">Pengguna</a></div>
            <div class="breadcrumb-item">Tambah Baru</div>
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

        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-user-plus"></i> Formulir Pengguna Baru</h4>
            </div>
            <div class="card-body">
                <form action="<?= site_url('users/store') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" value="<?= old('username') ?>" required placeholder="Contoh: staff_akuntansi">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="<?= old('email') ?>" required placeholder="nama@domain.com">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Nama Lengkap</label>
                                <input type="text" class="form-control" name="fullname" value="<?= old('fullname') ?>" placeholder="Nama lengkap staf / user">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Role / Level Akses</label>
                                <select name="group" class="form-control" required>
                                    <?php foreach ($groups as $g): ?>
                                        <option value="<?= $g->id ?>" <?= ($g->name == 'user') ? 'selected' : '' ?>>
                                            <?= ucfirst($g->name) ?> - <?= esc($g->description) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required placeholder="Minimal 8 karakter (huruf & angka)">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Ulangi Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="pass_confirm" required placeholder="Ketik ulang password di atas">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Pengguna
                        </button>
                        <a href="<?= site_url('users') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
