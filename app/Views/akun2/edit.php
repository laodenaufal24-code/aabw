<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('akun2') ?>" class="btn btn-primary">Back</a>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Edit Data Akun 2</h4>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= site_url('akun2/update/' . $akun2->id_akun2) ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label>Akun 1</label>
                        <select name="kode_akun1" class="form-control" required>
                            <?php foreach ($dtakun1 as $value) : ?>
                                <option value="<?= esc($value->kode_akun1) ?>"
                                    <?= (old('kode_akun1', $akun2->kode_akun1) == $value->kode_akun1) ? 'selected' : '' ?>>
                                    <?= esc($value->kode_akun1) ?> - <?= esc($value->nama_akun1) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kode Akun 2</label>
                        <input type="text" class="form-control" name="kode_akun2"
                            value="<?= esc(old('kode_akun2', $akun2->kode_akun2)) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Akun 2</label>
                        <input type="text" class="form-control" name="nama_akun2"
                            value="<?= esc(old('nama_akun2', $akun2->nama_akun2)) ?>" required>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>