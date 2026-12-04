<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Laporan Neraca</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Laporan Keuangan</div>
            <div class="breadcrumb-item">Neraca</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Laporan Neraca</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('laporan/neraca') ?>">
                    <div class="row align-items-end">
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="font-weight-bold">Per Tanggal Awal</label>
                            <input type="date" class="form-control" name="tglawal" value="<?= esc($tglawal) ?>" required>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="font-weight-bold">Per Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tglakhir" value="<?= esc($tglakhir) ?>" required>
                        </div>
                        <div class="col-md-4 col-sm-12 mb-3">
                            <button type="submit" class="btn btn-primary mr-1">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                            <button type="submit" formaction="<?= site_url('laporan/cetakneracapdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Laporan Neraca (Bentuk Skontro / Berdampingan) -->
        <div class="card">
            <div class="card-header">
                <h4>NERACA KEUANGAN (BALANCE SHEET)</h4>
                <div class="card-header-action">
                    <span class="badge badge-light mr-2">Per: <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                    <?php if ($laporan['isBalance']): ?>
                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> BALANCE</span>
                    <?php else: ?>
                        <span class="badge badge-danger"><i class="fas fa-times-circle"></i> TIDAK BALANCE</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- KOLOM KIRI: AKTIVA (ASET) -->
                    <div class="col-md-6 mb-4">
                        <div class="border rounded p-3 h-100 bg-white">
                            <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3">
                                <i class="fas fa-building"></i> AKTIVA (ASET)
                            </h5>

                            <!-- 1. Aktiva Lancar -->
                            <h6 class="font-weight-bold text-dark mt-2">Aktiva Lancar:</h6>
                            <table class="table table-sm table-borderless mb-2">
                                <tbody>
                                    <?php foreach ($laporan['aktivaLancar'] as $al): ?>
                                        <tr>
                                            <td style="width: 25%;" class="text-muted"><?= esc($al['kode']) ?></td>
                                            <td style="width: 45%;"><?= esc($al['nama']) ?></td>
                                            <td style="width: 30%;" class="text-right">Rp <?= number_format($al['saldo'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold border-top">
                                        <td colspan="2" class="text-dark">Total Aktiva Lancar</td>
                                        <td class="text-right text-dark">Rp <?= number_format($laporan['totAktivaLancar'], 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <!-- 2. Aktiva Tetap -->
                            <h6 class="font-weight-bold text-dark mt-4">Aktiva Tetap:</h6>
                            <table class="table table-sm table-borderless mb-2">
                                <tbody>
                                    <?php foreach ($laporan['aktivaTetap'] as $at): ?>
                                        <tr>
                                            <td style="width: 25%;" class="text-muted"><?= esc($at['kode']) ?></td>
                                            <td style="width: 45%;"><?= esc($at['nama']) ?></td>
                                            <td style="width: 30%;" class="text-right <?= !empty($at['is_kontra']) ? 'text-danger' : '' ?>">
                                                <?= !empty($at['is_kontra']) ? '(Rp ' . number_format(abs($at['saldo']), 0, ',', '.') . ')' : 'Rp ' . number_format($at['saldo'], 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold border-top">
                                        <td colspan="2" class="text-dark">Total Aktiva Tetap (Nilai Buku)</td>
                                        <td class="text-right text-dark">Rp <?= number_format($laporan['totAktivaTetap'], 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <!-- TOTAL AKTIVA -->
                            <div class="d-flex justify-content-between align-items-center bg-primary text-white p-3 rounded mt-4">
                                <h6 class="mb-0 text-uppercase font-weight-bold">TOTAL AKTIVA</h6>
                                <h5 class="mb-0 font-weight-bold">Rp <?= number_format($laporan['totAktiva'], 0, ',', '.') ?></h5>
                            </div>
                        </div>
                    </div>

                    <!-- KOLOM KANAN: KEWAJIBAN & EKUITAS (PASIVA) -->
                    <div class="col-md-6 mb-4">
                        <div class="border rounded p-3 h-100 bg-white">
                            <h5 class="text-success font-weight-bold border-bottom pb-2 mb-3">
                                <i class="fas fa-hand-holding-usd"></i> KEWAJIBAN & EKUITAS
                            </h5>

                            <!-- 1. Kewajiban (Utang) -->
                            <h6 class="font-weight-bold text-dark mt-2">Kewajiban / Utang:</h6>
                            <table class="table table-sm table-borderless mb-2">
                                <tbody>
                                    <?php if (empty($laporan['kewajiban'])): ?>
                                        <tr><td colspan="3" class="text-muted font-italic">Tidak ada saldo utang</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($laporan['kewajiban'] as $kw): ?>
                                            <tr>
                                                <td style="width: 25%;" class="text-muted"><?= esc($kw['kode']) ?></td>
                                                <td style="width: 45%;"><?= esc($kw['nama']) ?></td>
                                                <td style="width: 30%;" class="text-right">Rp <?= number_format($kw['saldo'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold border-top">
                                        <td colspan="2" class="text-dark">Total Kewajiban</td>
                                        <td class="text-right text-dark">Rp <?= number_format($laporan['totKewajiban'], 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <!-- 2. Ekuitas / Modal -->
                            <h6 class="font-weight-bold text-dark mt-4">Ekuitas (Modal):</h6>
                            <table class="table table-sm table-borderless mb-2">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;" class="text-muted">3101</td>
                                        <td style="width: 45%;">Modal Pemilik (Awal)</td>
                                        <td style="width: 30%;" class="text-right">Rp <?= number_format($laporan['modalAwal'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">-</td>
                                        <td><?= $laporan['isLaba'] ? 'Laba Bersih Berjalan' : 'Rugi Bersih Berjalan' ?></td>
                                        <td class="text-right <?= $laporan['isLaba'] ? 'text-success' : 'text-danger' ?>">
                                            <?= $laporan['isLaba'] ? 'Rp ' . number_format($laporan['labaBersih'], 0, ',', '.') : '(Rp ' . number_format(abs($laporan['labaBersih']), 0, ',', '.') . ')' ?>
                                        </td>
                                    </tr>
                                    <?php if ($laporan['prive'] > 0): ?>
                                        <tr>
                                            <td class="text-muted">3201</td>
                                            <td>Prive Pemilik</td>
                                            <td class="text-right text-danger">(Rp <?= number_format($laporan['prive'], 0, ',', '.') ?>)</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold border-top">
                                        <td colspan="2" class="text-dark">Total Ekuitas (Modal Akhir)</td>
                                        <td class="text-right text-dark">Rp <?= number_format($laporan['modalAkhir'], 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <!-- TOTAL PASIVA -->
                            <div class="d-flex justify-content-between align-items-center bg-success text-white p-3 rounded mt-4">
                                <h6 class="mb-0 text-uppercase font-weight-bold">TOTAL KEWAJIBAN & EKUITAS</h6>
                                <h5 class="mb-0 font-weight-bold">Rp <?= number_format($laporan['totPasiva'], 0, ',', '.') ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke text-muted small d-flex justify-content-between align-items-center">
                <span>Status Keseimbangan: 
                    <?php if ($laporan['isBalance']): ?>
                        <strong class="text-success"><i class="fas fa-check-circle"></i> SEIMBANG (Total Aktiva = Total Pasiva)</strong>
                    <?php else: ?>
                        <strong class="text-danger"><i class="fas fa-exclamation-triangle"></i> SELISIH: Rp <?= number_format(abs($laporan['totAktiva'] - $laporan['totPasiva']), 0, ',', '.') ?></strong>
                    <?php endif; ?>
                </span>
                <span class="font-weight-bold">SIA KOMAK-TI-IPB</span>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
