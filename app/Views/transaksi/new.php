<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('transaksi') ?>" class="btn btn-primary">Back</a>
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
                <h4>Tambah Data Transaksi</h4>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= site_url('transaksi') ?>">
                    <?= csrf_field() ?>

                    <!-- Info Kwitansi Otomatis -->
                    <div class="form-group">
                        <label>No. Kwitansi (Otomatis)</label>
                        <input type="text" class="form-control" value="<?= esc($kwitansi ?? '') ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal"
                            value="<?= esc(old('tanggal', date('Y-m-d'))) ?>" placeholder="Tanggal" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <input type="text" class="form-control" name="deskripsi"
                            value="<?= esc(old('deskripsi')) ?>" placeholder="Deskripsi" required>
                    </div>

                    <div class="form-group">
                        <label>Ket Jurnal</label>
                        <input type="text" class="form-control" name="ketjurnal" maxlength="100"
                            value="<?= esc(old('ketjurnal')) ?>" placeholder="Ket Jurnal" required>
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
                                    <!-- Disisipkan dinamis melalui fungsi Barisbaru() di custom.js -->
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
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Save</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
