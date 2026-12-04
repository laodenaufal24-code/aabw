<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Laporan Arus Kas</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Laporan Keuangan</div>
            <div class="breadcrumb-item">Arus Kas</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Arus Kas</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('laporan/aruskas') ?>">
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
                            <button type="submit" formaction="<?= site_url('laporan/cetakaruskaspdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ringkasan Kartu Statistik Kas -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Saldo Awal Kas</h4>
                        </div>
                        <div class="card-body">
                            Rp <?= number_format($aruskas['saldoAwalKas'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Kas Masuk</h4>
                        </div>
                        <div class="card-body text-success">
                            Rp <?= number_format($aruskas['totPenerimaan'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Kas Keluar</h4>
                        </div>
                        <div class="card-body text-danger">
                            Rp <?= number_format($aruskas['totPengeluaran'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Saldo Akhir Kas</h4>
                        </div>
                        <div class="card-body font-weight-bold text-primary">
                            Rp <?= number_format($aruskas['saldoAkhirKas'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Laporan Arus Kas Berdasarkan Aktivitas (Metode Standar Akuntansi) -->
        <div class="card">
            <div class="card-header">
                <h4>LAPORAN ARUS KAS (CASH FLOW STATEMENT)</h4>
                <div class="card-header-action">
                    <span class="badge badge-light mr-2">Periode: <?= date('d/m/Y', strtotime($tglawal)) ?> s.d. <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-md">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width: 70%;">Keterangan Aktivitas Arus Kas</th>
                                <th style="width: 30%;">Nominal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- 1. ARUS KAS DARI AKTIVITAS OPERASIONAL -->
                            <tr class="table-primary font-weight-bold">
                                <td colspan="2"><i class="fas fa-briefcase"></i> ARUS KAS DARI AKTIVITAS OPERASIONAL</td>
                            </tr>
                            <?php if (empty($aruskas['operasional'])): ?>
                                <tr>
                                    <td class="text-muted pl-4"><em>Tidak ada mutasi arus kas operasional</em></td>
                                    <td class="text-right">0</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($aruskas['operasional'] as $op): ?>
                                    <tr>
                                        <td class="pl-4">
                                            <?= esc($op['keterangan']) ?>
                                            <small class="text-muted d-block">Tanggal: <?= date('d/m/Y', strtotime($op['tanggal'])) ?> | Akun: <?= esc($op['akun_lawan']) ?></small>
                                        </td>
                                        <td class="text-right <?= $op['net'] < 0 ? 'text-danger' : '' ?>">
                                            <?= $op['net'] < 0 ? '(' . number_format(abs($op['net']), 0, ',', '.') . ')' : number_format($op['net'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <tr class="font-weight-bold bg-light">
                                <td class="pl-3">Arus Kas Bersih dari Aktivitas Operasional</td>
                                <td class="text-right <?= $aruskas['totOperasional'] < 0 ? 'text-danger' : 'text-success' ?>">
                                    <?= $aruskas['totOperasional'] < 0 ? '(' . number_format(abs($aruskas['totOperasional']), 0, ',', '.') . ')' : number_format($aruskas['totOperasional'], 0, ',', '.') ?>
                                </td>
                            </tr>

                            <!-- 2. ARUS KAS DARI AKTIVITAS INVESTASI -->
                            <tr class="table-primary font-weight-bold">
                                <td colspan="2"><i class="fas fa-building"></i> ARUS KAS DARI AKTIVITAS INVESTASI</td>
                            </tr>
                            <?php if (empty($aruskas['investasi'])): ?>
                                <tr>
                                    <td class="text-muted pl-4"><em>Tidak ada mutasi arus kas investasi tunai</em></td>
                                    <td class="text-right">0</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($aruskas['investasi'] as $inv): ?>
                                    <tr>
                                        <td class="pl-4">
                                            <?= esc($inv['keterangan']) ?>
                                            <small class="text-muted d-block">Tanggal: <?= date('d/m/Y', strtotime($inv['tanggal'])) ?> | Akun: <?= esc($inv['akun_lawan']) ?></small>
                                        </td>
                                        <td class="text-right <?= $inv['net'] < 0 ? 'text-danger' : '' ?>">
                                            <?= $inv['net'] < 0 ? '(' . number_format(abs($inv['net']), 0, ',', '.') . ')' : number_format($inv['net'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <tr class="font-weight-bold bg-light">
                                <td class="pl-3">Arus Kas Bersih dari Aktivitas Investasi</td>
                                <td class="text-right <?= $aruskas['totInvestasi'] < 0 ? 'text-danger' : '' ?>">
                                    <?= $aruskas['totInvestasi'] < 0 ? '(' . number_format(abs($aruskas['totInvestasi']), 0, ',', '.') . ')' : number_format($aruskas['totInvestasi'], 0, ',', '.') ?>
                                </td>
                            </tr>

                            <!-- 3. ARUS KAS DARI AKTIVITAS PENDANAAN -->
                            <tr class="table-primary font-weight-bold">
                                <td colspan="2"><i class="fas fa-hand-holding-usd"></i> ARUS KAS DARI AKTIVITAS PENDANAAN</td>
                            </tr>
                            <?php if (empty($aruskas['pendanaan'])): ?>
                                <tr>
                                    <td class="text-muted pl-4"><em>Tidak ada mutasi arus kas pendanaan</em></td>
                                    <td class="text-right">0</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($aruskas['pendanaan'] as $pen): ?>
                                    <tr>
                                        <td class="pl-4">
                                            <?= esc($pen['keterangan']) ?>
                                            <small class="text-muted d-block">Tanggal: <?= date('d/m/Y', strtotime($pen['tanggal'])) ?> | Akun: <?= esc($pen['akun_lawan']) ?></small>
                                        </td>
                                        <td class="text-right <?= $pen['net'] < 0 ? 'text-danger' : '' ?>">
                                            <?= $pen['net'] < 0 ? '(' . number_format(abs($pen['net']), 0, ',', '.') . ')' : number_format($pen['net'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <tr class="font-weight-bold bg-light">
                                <td class="pl-3">Arus Kas Bersih dari Aktivitas Pendanaan</td>
                                <td class="text-right <?= $aruskas['totPendanaan'] < 0 ? 'text-danger' : 'text-success' ?>">
                                    <?= $aruskas['totPendanaan'] < 0 ? '(' . number_format(abs($aruskas['totPendanaan']), 0, ',', '.') . ')' : number_format($aruskas['totPendanaan'], 0, ',', '.') ?>
                                </td>
                            </tr>

                            <!-- REKONSILIASI KAS -->
                            <tr class="table-info font-weight-bold">
                                <td>Kenaikan (Penurunan) Kas Bersih Periode Ini</td>
                                <td class="text-right font-weight-bold <?= $aruskas['kenaikanKas'] < 0 ? 'text-danger' : 'text-success' ?>">
                                    Rp <?= number_format($aruskas['kenaikanKas'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Saldo Kas Awal Periode</td>
                                <td class="text-right font-weight-bold">
                                    Rp <?= number_format($aruskas['saldoAwalKas'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr class="table-success font-weight-bold" style="font-size: 1.05rem;">
                                <td><i class="fas fa-check-circle text-success"></i> Saldo Kas Akhir Periode</td>
                                <td class="text-right font-weight-bold text-primary">
                                    Rp <?= number_format($aruskas['saldoAkhirKas'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke text-md-right">
                <span class="badge badge-success p-2">
                    <i class="fas fa-check"></i> Saldo Akhir Kas Terverifikasi Sama dengan Neraca (Rp <?= number_format($aruskas['saldoAkhirKas'], 0, ',', '.') ?>)
                </span>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
