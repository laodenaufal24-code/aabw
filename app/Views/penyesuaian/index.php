<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('penyesuaian/new') ?>" class="btn btn-primary">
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
                <h4>DATA PENYESUAIAN</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th class="text-right">Nilai</th>
                                <th class="text-center">Waktu</th>
                                <th class="text-right">Jumlah</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dtpenyesuaian)) : ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data penyesuaian.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($dtpenyesuaian as $key => $value) : ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= esc($value->tanggal) ?></td>
                                        <td><?= esc($value->deskripsi) ?></td>
                                        <td class="text-right"><?= number_format((float) $value->nilai, 0, ',', '.') ?></td>
                                        <td class="text-center"><?= esc($value->waktu) ?></td>
                                        <td class="text-right"><?= number_format((float) $value->jumlah, 0, ',', '.') ?></td>
                                        <td class="text-center" style="width:25%">
                                            <a href="<?= site_url('penyesuaian/show/' . $value->id_penyesuaian) ?>" class="btn btn-info btn-sm">
                                                <i class="fas fa-bars"></i> Detail
                                            </a>
                                            <a href="<?= site_url('penyesuaian/edit/' . $value->id_penyesuaian) ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-pencil-alt"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                data-confirm="Ingin menghapus data ini? | Apakah anda yakin?"
                                                data-confirm-yes="hapus(<?= (int) $value->id_penyesuaian ?>)">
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
        window.location.href = BASE_URL + "penyesuaian/delete/" + id;
    }
</script>
<?= $this->endSection() ?>
