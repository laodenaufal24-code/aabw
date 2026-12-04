<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Laporan Laba Rugi</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Laporan Keuangan</div>
            <div class="breadcrumb-item">Laba Rugi</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Laba Rugi</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('laporan/labarugi') ?>">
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
                            <button type="submit" formaction="<?= site_url('laporan/cetaklabarugipdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Tabel Laba Rugi -->
        <div class="card">
            <div class="card-header">
                <h4>LAPORAN LABA RUGI (INCOME STATEMENT)</h4>
                <div class="card-header-action">
                    <span class="badge badge-light mr-2">Periode: <?= date('d/m/Y', strtotime($tglawal)) ?> s.d. <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                    <span class="badge badge-<?= $laporan['isLaba'] ? 'success' : 'danger' ?>">
                        <?= $laporan['isLaba'] ? 'LABA' : 'RUGI' ?> Rp <?= number_format(abs($laporan['labaBersih']), 0, ',', '.') ?>
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 15%;">Kode Akun</th>
                                <th style="width: 55%;">Keterangan Akun</th>
                                <th style="width: 30%;" class="text-right">Jumlah (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- 1. PENDAPATAN -->
                            <tr class="bg-light font-weight-bold">
                                <td colspan="3" class="text-primary text-uppercase">A. PENDAPATAN USAHA</td>
                            </tr>
                            <?php foreach ($laporan['pendapatan'] as $p): ?>
                                <tr>
                                    <td class="text-center font-weight-bold"><?= esc($p['kode']) ?></td>
                                    <td><?= esc($p['nama']) ?></td>
                                    <td class="text-right">Rp <?= number_format($p['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="font-weight-bold" style="background-color: #e3f2fd;">
                                <td colspan="2" class="text-right text-uppercase">Total Pendapatan Usaha</td>
                                <td class="text-right text-primary font-weight-bold">Rp <?= number_format($laporan['totPendapatan'], 0, ',', '.') ?></td>
                            </tr>

                            <!-- 2. BEBAN-BEBAN -->
                            <tr class="bg-light font-weight-bold">
                                <td colspan="3" class="text-danger text-uppercase">B. BEBAN USAHA</td>
                            </tr>
                            <?php foreach ($laporan['beban'] as $b): ?>
                                <tr>
                                    <td class="text-center font-weight-bold"><?= esc($b['kode']) ?></td>
                                    <td><?= esc($b['nama']) ?></td>
                                    <td class="text-right">Rp <?= number_format($b['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="font-weight-bold" style="background-color: #ffebee;">
                                <td colspan="2" class="text-right text-uppercase">Total Beban Usaha</td>
                                <td class="text-right text-danger font-weight-bold">Rp <?= number_format($laporan['totBeban'], 0, ',', '.') ?></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="<?= $laporan['isLaba'] ? 'bg-success text-white' : 'bg-danger text-white' ?> font-weight-bold" style="font-size: 15px;">
                                <td colspan="2" class="text-right text-uppercase">
                                    <?= $laporan['isLaba'] ? 'LABA BERSIH (NET PROFIT)' : 'RUGI BERSIH (NET LOSS)' ?>
                                </td>
                                <td class="text-right font-weight-bold">
                                    Rp <?= number_format(abs($laporan['labaBersih']), 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke text-muted small d-flex justify-content-between align-items-center">
                <span>Hasil Usaha: <strong><?= $laporan['isLaba'] ? 'Mengalami Surplus / Laba' : 'Mengalami Defisit / Rugi' ?></strong></span>
                <span class="font-weight-bold">SIA KOMAK-TI-IPB</span>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
