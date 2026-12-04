<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('penyesuaian') ?>" class="btn btn-primary">Back</a>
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
                <h4>Edit Data Penyesuaian</h4>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= site_url('penyesuaian/update/' . $dtpenyesuaian->id_penyesuaian) ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal"
                            value="<?= esc(old('tanggal', $dtpenyesuaian->tanggal)) ?>" placeholder="Tanggal" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <input type="text" class="form-control" name="deskripsi"
                            value="<?= esc(old('deskripsi', $dtpenyesuaian->deskripsi)) ?>" placeholder="Deskripsi" required>
                    </div>

                    <div class="form-group">
                        <label>Nilai Yang Disesuaikan</label>
                        <input type="number" class="form-control" onkeyup="hitung()" name="nilai" id="nilai"
                            value="<?= esc(old('nilai', $dtpenyesuaian->nilai)) ?>" placeholder="Nilai" min="0" step="any" required>
                    </div>

                    <div class="form-group">
                        <label>Waktu Disesuaikan (Bulan)</label>
                        <input type="number" class="form-control" onkeyup="hitung()" name="waktu" id="waktu"
                            value="<?= esc(old('waktu', $dtpenyesuaian->waktu)) ?>" placeholder="Waktu" min="1" step="1" required>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Disesuaikan</label>
                        <input type="number" class="form-control" name="jumlah" id="jumlah"
                            value="<?= esc(old('jumlah', $dtpenyesuaian->jumlah)) ?>" placeholder="Jumlah" step="any" readonly required>
                    </div>

                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tableLoop">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Kode Akun</th>
                                        <th>Debit</th>
                                        <th>Kredit</th>
                                        <th>Status</th>
                                        <th class="text-center" style="width:15%">
                                            <button type="button" class="btn btn-primary btn-sm btn-block" id="BarisBaru">
                                                <i class="fa fa-plus"></i> Add Baris
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0; ?>
                                    <?php foreach ($dtnilaipenyesuaian as $item) : ?>
                                        <?php $i++; ?>
                                        <tr>
                                            <td class="text-center"><?= $i ?></td>
                                            <td>
                                                <input type="hidden" name="id_nilaipenyesuaian[]" value="<?= (int) $item->id_nilaipenyesuaian ?>">
                                                <select class="form-control" name="kode_akun3[]" id="kode_akun3<?= $i ?>" required>
                                                    <option value="">- Pilih Data -</option>
                                                    <?php foreach ($dtakun3 as $akun) : ?>
                                                        <option value="<?= esc($akun->kode_akun3) ?>"
                                                            <?= ($item->kode_akun3 == $akun->kode_akun3) ? 'selected' : '' ?>>
                                                            <?= esc($akun->kode_akun3) ?> | <?= esc($akun->nama_akun3) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="debit[]" class="form-control"
                                                    value="<?= esc($item->debit) ?>" min="0" step="any" required>
                                            </td>
                                            <td>
                                                <input type="number" name="kredit[]" class="form-control"
                                                    value="<?= esc($item->kredit) ?>" min="0" step="any" required>
                                            </td>
                                            <td>
                                                <select class="form-control" name="id_status[]" id="id_status<?= $i ?>" required>
                                                    <option value="">- Pilih Data -</option>
                                                    <?php foreach ($dtstatus as $st) : ?>
                                                        <option value="<?= esc($st->id_status) ?>"
                                                            <?= ($item->id_status == $st->id_status) ? 'selected' : '' ?>>
                                                            <?= esc($st->status) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-warning" title="Hapus Baris" id="HapusBaris">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light font-weight-bold">
                                        <td colspan="2" class="text-right">Total</td>
                                        <td id="totalDebitDisplay">Rp 0</td>
                                        <td id="totalKreditDisplay">Rp 0</td>
                                        <td colspan="2" class="text-center">
                                            <span id="statusBalance" class="badge badge-secondary">Belum Diisi</span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
