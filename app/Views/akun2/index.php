<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('akun2/new') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>

    <!-- Flash message (dikirim dari controller lewat ->with()) -->
    <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type) : ?>
        <?php if (session()->getFlashdata($key)) : ?>
            <div class="alert alert-<?= $type ?> alert-dismissible show fade">
                <div class="alert-body">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= esc(session()->getFlashdata($key)) ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>AKUN 2</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Akun 2</th>
                                <th>Nama Akun 2</th>
                                <th>Nama Akun 1</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dtakun2)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($dtakun2 as $key => $value) : ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= esc($value->kode_akun2) ?></td>
                                        <td><?= esc($value->nama_akun2) ?></td>
                                        <td><?= esc($value->nama_akun1) ?></td>
                                        <td class="text-center" style="width:21%">
                                            <a href="<?= site_url('akun2/edit/' . $value->id_akun2) ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-pencil-alt"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                data-confirm="Ingin menghapus data ini? | Apakah anda yakin?"
                                                data-confirm-yes="hapus(<?= (int) $value->id_akun2 ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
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

<?= $this->section('scripts') ?>
<script>
    // Dipanggil dari tombol Yes pada dialog konfirmasi Stisla
    function hapus(id) {
        window.location.href = BASE_URL + "akun2/delete/" + id;
    }
</script>
<?= $this->endSection() ?>