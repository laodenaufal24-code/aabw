<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Laporan Perubahan Modal</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Laporan Keuangan</div>
            <div class="breadcrumb-item">Perubahan Modal</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Perubahan Modal</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('laporan/perubahanmodal') ?>">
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
                            <button type="submit" formaction="<?= site_url('laporan/cetakperubahanmodalpdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Tabel Perubahan Modal -->
        <div class="card">
            <div class="card-header">
                <h4>LAPORAN PERUBAHAN EKUITAS (STATEMENT OF CHANGES IN EQUITY)</h4>
                <div class="card-header-action">
                    <span class="badge badge-light mr-2">Periode: <?= date('d/m/Y', strtotime($tglawal)) ?> s.d. <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 70%;">Keterangan Perubahan Ekuitas</th>
                                <th style="width: 30%;" class="text-right">Jumlah (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>Modal Awal Pemilik</strong>
                                    <div class="text-muted small">Per <?= date('d F Y', strtotime($tglawal)) ?></div>
                                </td>
                                <td class="text-right font-weight-bold">
                                    Rp <?= number_format($laporan['modalAwal'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <?= $laporan['isLaba'] ? 'Laba Bersih Periode Berjalan' : 'Rugi Bersih Periode Berjalan' ?>
                                </td>
                                <td class="text-right <?= $laporan['isLaba'] ? 'text-success' : 'text-danger' ?>">
                                    <?= $laporan['isLaba'] ? 'Rp ' . number_format($laporan['labaBersih'], 0, ',', '.') : '(Rp ' . number_format(abs($laporan['labaBersih']), 0, ',', '.') . ')' ?>
                                </td>
                            </tr>
                            <?php if ($laporan['prive'] > 0): ?>
                                <tr>
                                    <td>Pengambilan Prive Pemilik</td>
                                    <td class="text-right text-danger">
                                        (Rp <?= number_format($laporan['prive'], 0, ',', '.') ?>)
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <tr class="font-weight-bold" style="background-color: #f1f8e9;">
                                <td>
                                    <?= ($laporan['labaBersih'] - $laporan['prive'] >= 0) ? 'Penambahan Modal Bersih' : 'Pengurangan Modal Bersih' ?>
                                </td>
                                <td class="text-right <?= ($laporan['labaBersih'] - $laporan['prive'] >= 0) ? 'text-success' : 'text-danger' ?>">
                                    Rp <?= number_format($laporan['labaBersih'] - $laporan['prive'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="bg-primary text-white font-weight-bold" style="font-size: 15px;">
                                <td>
                                    MODAL AKHIR PEMILIK (Per <?= date('d F Y', strtotime($tglakhir)) ?>)
                                </td>
                                <td class="text-right font-weight-bold">
                                    Rp <?= number_format($laporan['modalAkhir'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke text-muted small d-flex justify-content-between align-items-center">
                <span>Perubahan Ekuitas: <strong>Modal Akhir Rp <?= number_format($laporan['modalAkhir'], 0, ',', '.') ?></strong></span>
                <span class="font-weight-bold">SIA KOMAK-TI-IPB</span>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
