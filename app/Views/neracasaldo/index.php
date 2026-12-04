<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Neraca Saldo</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Aktivitas</div>
            <div class="breadcrumb-item">Neraca Saldo</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Neraca Saldo</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('neracasaldo') ?>">
                    <div class="row align-items-end">
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="font-weight-bold">Tanggal Awal</label>
                            <input type="date" class="form-control" name="tglawal" value="<?= esc($tglawal) ?>" required>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="font-weight-bold">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tglakhir" value="<?= esc($tglakhir) ?>" required>
                        </div>
                        <div class="col-md-4 col-sm-12 mb-3">
                            <button type="submit" class="btn btn-primary mr-1">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                            <button type="submit" formaction="<?= site_url('neracasaldo/cetaknspdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Tabel Neraca Saldo -->
        <div class="card">
            <div class="card-header">
                <h4>DATA NERACA SALDO</h4>
                <div class="card-header-action">
                    <span class="badge badge-light mr-2">Periode: <?= date('d/m/Y', strtotime($tglawal)) ?> s.d. <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                    <?php if ($dataNeracaSaldo['isBalance']): ?>
                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> BALANCE</span>
                    <?php else: ?>
                        <span class="badge badge-danger"><i class="fas fa-times-circle"></i> TIDAK BALANCE</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-md mb-0">
                        <thead class="thead-dark text-center">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th style="width: 140px;">Kode Akun</th>
                                <th>Nama Akun</th>
                                <th style="width: 180px;">Debit (Rp)</th>
                                <th style="width: 180px;">Kredit (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataNeracaSaldo['rows'])): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle"></i> Tidak ada data transaksi pada periode ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($dataNeracaSaldo['rows'] as $row): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center font-weight-bold text-primary"><?= esc($row['kode_akun3']) ?></td>
                                        <td><?= esc($row['nama_akun3']) ?></td>
                                        <td class="text-right">
                                            <?= $row['debit'] > 0 ? number_format($row['debit'], 0, ',', '.') : '-' ?>
                                        </td>
                                        <td class="text-right">
                                            <?= $row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td colspan="3" class="text-center text-uppercase">TOTAL</td>
                                <td class="text-right text-primary font-weight-bold" style="font-size: 14px;">
                                    Rp <?= number_format($dataNeracaSaldo['totalDebit'], 0, ',', '.') ?>
                                </td>
                                <td class="text-right text-success font-weight-bold" style="font-size: 14px;">
                                    Rp <?= number_format($dataNeracaSaldo['totalKredit'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke text-muted small d-flex justify-content-between align-items-center">
                <span>Total Akun Terdaftar: <strong><?= count($dataNeracaSaldo['rows']) ?> Akun</strong></span>
                <span>Status: 
                    <?php if ($dataNeracaSaldo['isBalance']): ?>
                        <strong class="text-success">Seimbang (Debit = Kredit)</strong>
                    <?php else: ?>
                        <strong class="text-danger">Selisih Rp <?= number_format(abs($dataNeracaSaldo['totalDebit'] - $dataNeracaSaldo['totalKredit']), 0, ',', '.') ?></strong>
                    <?php endif; ?>
                </span>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
