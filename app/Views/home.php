<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center">
        <div>
            <h1>Ringkasan Akuntansi</h1>
            <div style="font-size: 12.5px; color: var(--ink-muted); margin-top: 2px;">
                Komputer Aplikasi Akuntansi (AKN) &mdash; Sekolah Vokasi IPB
            </div>
        </div>
        <div>
            <a href="<?= site_url('transaksi/new') ?>" class="btn btn-primary btn-sm px-3 py-2">
                <i class="fas fa-plus mr-1"></i> Catat Transaksi
            </a>
        </div>
    </div>

    <div class="section-body">
        <!-- KPI Row -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                <div class="kpi-card">
                    <div class="kpi-label">Total Mutasi Jurnal</div>
                    <div class="kpi-value">Rp <?= number_format($totalMutasi, 0, ',', '.') ?></div>
                    <div class="kpi-meta">Akumulasi sisi debit transaksi aktif</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                <div class="kpi-card">
                    <div class="kpi-label">Transaksi Jurnal</div>
                    <div class="kpi-value"><?= number_format($totalTransaksi) ?></div>
                    <div class="kpi-meta">Bukti transaksi tercatat</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-md-0">
                <div class="kpi-card">
                    <div class="kpi-label">Jurnal Penyesuaian</div>
                    <div class="kpi-value"><?= number_format($totalPenyesuaian) ?></div>
                    <div class="kpi-meta">Entri penyesuaian akhir periode</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="kpi-card">
                    <div class="kpi-label">Daftar Kode Akun</div>
                    <div class="kpi-value"><?= number_format($totalAkun) ?></div>
                    <div class="kpi-meta">Akun level 3 terdaftar</div>
                </div>
            </div>
        </div>

        <!-- Ledger Preview & Quick Links -->
        <div class="row">
            <div class="col-lg-8 col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Transaksi Terbaru</h4>
                        <a href="<?= site_url('transaksi') ?>" style="font-size: 12.5px; font-weight: 600;">
                            Lihat semua &rarr;
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 90px;">Kwitansi</th>
                                        <th style="width: 115px;">Tanggal</th>
                                        <th>Deskripsi</th>
                                        <th class="text-right" style="width: 160px;">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (! empty($recentTransaksi)): ?>
                                        <?php foreach ($recentTransaksi as $row): ?>
                                            <tr>
                                                <td class="font-mono" style="font-weight: 600; font-size: 12.5px;">
                                                    <?= esc($row->kwitansi) ?>
                                                </td>
                                                <td class="font-mono" style="font-size: 12.5px; color: var(--ink-secondary);">
                                                    <?= $row->tanggal ? date('d/m/Y', strtotime($row->tanggal)) : '-' ?>
                                                </td>
                                                <td>
                                                    <div style="font-weight: 600; color: var(--ink-primary);"><?= esc($row->deskripsi) ?></div>
                                                    <?php if (! empty($row->ketjurnal)): ?>
                                                        <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($row->ketjurnal) ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-right font-mono" style="font-weight: 600;">
                                                    Rp <?= number_format((float) $row->nominal, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4" style="color: var(--ink-muted);">
                                                Belum ada data transaksi tercatat.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Siklus &amp; Laporan Keuangan</h4>
                    </div>
                    <div class="card-body">
                        <a href="<?= site_url('jurnalumum') ?>" class="quick-link-row">
                            <div>
                                <div class="ql-title">Jurnal Umum</div>
                                <div class="ql-desc">Rekap pencatatan debit &amp; kredit</div>
                            </div>
                            <i class="fas fa-chevron-right" style="font-size: 11px; color: var(--ink-muted);"></i>
                        </a>
                        <a href="<?= site_url('neracasaldo') ?>" class="quick-link-row">
                            <div>
                                <div class="ql-title">Neraca Saldo</div>
                                <div class="ql-desc">Uji keseimbangan saldo buku besar</div>
                            </div>
                            <i class="fas fa-chevron-right" style="font-size: 11px; color: var(--ink-muted);"></i>
                        </a>
                        <a href="<?= site_url('neracalajur') ?>" class="quick-link-row">
                            <div>
                                <div class="ql-title">Neraca Lajur (10 Kolom)</div>
                                <div class="ql-desc">Kertas kerja penyesuaian &amp; ikhtisar</div>
                            </div>
                            <i class="fas fa-chevron-right" style="font-size: 11px; color: var(--ink-muted);"></i>
                        </a>
                        <a href="<?= site_url('laporan/labarugi') ?>" class="quick-link-row">
                            <div>
                                <div class="ql-title">Laporan Laba Rugi</div>
                                <div class="ql-desc">Pendapatan, beban, dan laba bersih</div>
                            </div>
                            <i class="fas fa-chevron-right" style="font-size: 11px; color: var(--ink-muted);"></i>
                        </a>
                        <a href="<?= site_url('laporan/neraca') ?>" class="quick-link-row">
                            <div>
                                <div class="ql-title">Neraca Keuangan</div>
                                <div class="ql-desc">Posisi aktiva, kewajiban, dan modal</div>
                            </div>
                            <i class="fas fa-chevron-right" style="font-size: 11px; color: var(--ink-muted);"></i>
                        </a>
                        <a href="<?= site_url('laporan/aruskas') ?>" class="quick-link-row mb-0">
                            <div>
                                <div class="ql-title">Laporan Arus Kas</div>
                                <div class="ql-desc">Aliran kas operasi, investasi &amp; pendanaan</div>
                            </div>
                            <i class="fas fa-chevron-right" style="font-size: 11px; color: var(--ink-muted);"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
