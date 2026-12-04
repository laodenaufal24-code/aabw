<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('akun3') ?>" class="btn btn-primary">Back</a>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible show fade">
            <div class="alert-body">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Data Akun 3</h4>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= site_url('akun3') ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label>Akun 1</label>
                        <select name="kode_akun1" id="akun1" class="form-control" required>
                            <option value="">-- Pilih Akun 1 --</option>
                            <?php foreach ($dtakun1 as $value) : ?>
                                <option value="<?= esc($value->id_akun1) ?>"
                                    <?= old('kode_akun1') == $value->id_akun1 ? 'selected' : '' ?>>
                                    <?= esc($value->kode_akun1) ?> - <?= esc($value->nama_akun1) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Akun 2</label>
                        <select name="kode_akun2" id="akun2" class="form-control" required>
                            <option value="">-- Pilih Akun 2 --</option>
                            <?php foreach ($dtakun2 as $value) : ?>
                                <option value="<?= esc($value->id_akun2) ?>"
                                    data-akun1="<?= esc($value->kode_akun1) ?>"
                                    <?= old('kode_akun2') == $value->id_akun2 ? 'selected' : '' ?>>
                                    <?= esc($value->kode_akun2) ?> - <?= esc($value->nama_akun2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kode Akun 3</label>
                        <input type="number" class="form-control" name="kode_akun3"
                            value="<?= esc(old('kode_akun3')) ?>" placeholder="Masukkan Kode Akun 3" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Akun 3</label>
                        <input type="text" class="form-control" name="nama_akun3" maxlength="50"
                            value="<?= esc(old('nama_akun3')) ?>" placeholder="Masukkan Nama Akun 3" required>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Save</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Tampilkan hanya Akun 2 yang sesuai dengan Akun 1 terpilih
    const akun1 = document.getElementById('akun1');
    const akun2 = document.getElementById('akun2');

    function filterAkun2() {
        Array.from(akun2.options).forEach(function(opt) {
            if (!opt.value) return;
            const cocok = opt.dataset.akun1 === akun1.value;
            opt.hidden = !cocok;
            opt.disabled = !cocok;
        });
        if (akun2.selectedOptions[0] && akun2.selectedOptions[0].disabled) {
            akun2.value = '';
        }
    }

    akun1.addEventListener('change', filterAkun2);
    filterAkun2();
</script>
<?= $this->endSection() ?>