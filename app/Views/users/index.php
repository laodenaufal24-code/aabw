<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Manajemen Pengguna (User Management)</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Pengguna</div>
            <div class="breadcrumb-item">Daftar Pengguna</div>
        </div>
    </div>

    <div class="section-body">
        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <?= session()->getFlashdata('message') ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert"><span>&times;</span></button>
                    <?= session()->getFlashdata('error') ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-users-cog"></i> DAFTAR PENGGUNA SISTEM</h4>
                <div class="card-header-action">
                    <a href="<?= site_url('users/add') ?>" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Tambah Pengguna Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table1">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role / Grup</th>
                                <th>Status Akun</th>
                                <th style="width: 250px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($userList)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data user.</td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($userList as $item): $u = $item['user']; ?>
                                    <tr>
                                        <td class="text-center"><?= $i++ ?></td>
                                        <td class="font-weight-bold">
                                            <i class="fas fa-user-circle text-primary mr-1"></i>
                                            <?= esc($u->username) ?>
                                        </td>
                                        <td><?= esc($u->fullname ?: '-') ?></td>
                                        <td><?= esc($u->email) ?></td>
                                        <td class="text-center">
                                            <!-- Form Ubah Grup / Role Inline -->
                                            <form action="<?= site_url('users/changegroup') ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= $u->id ?>">
                                                <select name="group" class="form-control form-control-sm d-inline-block" style="width: 130px;" onchange="this.form.submit()">
                                                    <?php foreach ($groups as $g): ?>
                                                        <option value="<?= $g->id ?>" <?= ($item['group_id'] == $g->id) ? 'selected' : '' ?>>
                                                            <?= ucfirst($g->name) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <!-- Tombol Toggle Aktivasi -->
                                            <form action="<?= site_url('users/activate') ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= $u->id ?>">
                                                <input type="hidden" name="active" value="<?= $u->active ?>">
                                                <?php if ($u->active == 1): ?>
                                                    <button type="submit" class="btn btn-sm btn-success" title="Klik untuk menonaktifkan">
                                                        <i class="fas fa-check-circle"></i> Aktif
                                                    </button>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-sm btn-secondary" title="Klik untuk mengaktifkan">
                                                        <i class="fas fa-times-circle"></i> Non-Aktif
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <!-- Tombol Reset / Ubah Password -->
                                            <a href="<?= site_url('users/changepassword/' . $u->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-key"></i> Ubah Password
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
