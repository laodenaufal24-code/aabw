<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('transaksi/new') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>

    <!-- Flash message -->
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
                <h4>DATA TRANSAKSI UMUM</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kwitansi</th>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>Ket Jurnal</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dttransaksi)) : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada data transaksi.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($dttransaksi as $key => $value) : ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= esc($value->kwitansi) ?></td>
                                        <td><?= esc($value->tanggal) ?></td>
                                        <td><?= esc($value->deskripsi) ?></td>
                                        <td><?= esc($value->ketjurnal) ?></td>
                                        <td class="text-center" style="width:25%">
                                            <a href="<?= site_url('transaksi/show/' . $value->id_transaksi) ?>" class="btn btn-info btn-sm">
                                                <i class="fas fa-bars"></i> Detail
                                            </a>
                                            <a href="<?= site_url('transaksi/edit/' . $value->id_transaksi) ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-pencil-alt"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                data-confirm="Ingin menghapus data ini? | Apakah anda yakin?"
                                                data-confirm-yes="hapus(<?= (int) $value->id_transaksi ?>)">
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
    function hapus(id) {
        window.location.href = BASE_URL + "transaksi/delete/" + id;
    }
</script>
<?= $this->endSection() ?>
