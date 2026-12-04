<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Neraca Lajur (Worksheet)</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Aktivitas</div>
            <div class="breadcrumb-item">Neraca Lajur</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Neraca Lajur</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('neracalajur') ?>">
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
                            <button type="submit" formaction="<?= site_url('neracalajur/cetaknlpdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Tabel Neraca Lajur (10 Kolom) -->
        <div class="card">
            <div class="card-header">
                <h4>KERTAS KERJA 10 KOLOM</h4>
                <div class="card-header-action">
                    <span class="badge badge-light mr-2">Periode: <?= date('d/m/Y', strtotime($tglawal)) ?> s.d. <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                    <?php if ($dataLajur['isBalance']): ?>
                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> BALANCE</span>
                    <?php else: ?>
                        <span class="badge badge-danger"><i class="fas fa-times-circle"></i> TIDAK BALANCE</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm mb-0" style="font-size: 11.5px;">
                        <thead class="thead-dark text-center align-middle">
                            <tr>
                                <th rowspan="2" class="align-middle" style="width: 45px;">No</th>
                                <th rowspan="2" class="align-middle" style="width: 80px;">Kode</th>
                                <th rowspan="2" class="align-middle" style="min-width: 170px;">Nama Akun</th>
                                <th colspan="2">Neraca Saldo</th>
                                <th colspan="2">Penyesuaian</th>
                                <th colspan="2">NS Disesuaikan</th>
                                <th colspan="2">Laba Rugi</th>
                                <th colspan="2">Neraca</th>
                            </tr>
                            <tr>
                                <th style="min-width: 95px;">Debit (Rp)</th>
                                <th style="min-width: 95px;">Kredit (Rp)</th>
                                <th style="min-width: 95px;">Debit (Rp)</th>
                                <th style="min-width: 95px;">Kredit (Rp)</th>
                                <th style="min-width: 95px;">Debit (Rp)</th>
                                <th style="min-width: 95px;">Kredit (Rp)</th>
                                <th style="min-width: 95px;">Debit (Rp)</th>
                                <th style="min-width: 95px;">Kredit (Rp)</th>
                                <th style="min-width: 95px;">Debit (Rp)</th>
                                <th style="min-width: 95px;">Kredit (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataLajur['rows'])): ?>
                                <tr>
                                    <td colspan="13" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle"></i> Tidak ada data transaksi/penyesuaian pada periode ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($dataLajur['rows'] as $r): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center font-weight-bold text-primary"><?= esc($r['kode_akun3']) ?></td>
                                        <td><?= esc($r['nama_akun3']) ?></td>
                                        <!-- NS -->
                                        <td class="text-right"><?= $r['ns_d'] > 0 ? number_format($r['ns_d'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-right"><?= $r['ns_k'] > 0 ? number_format($r['ns_k'], 0, ',', '.') : '-' ?></td>
                                        <!-- AJP -->
                                        <td class="text-right"><?= $r['ajp_d'] > 0 ? number_format($r['ajp_d'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-right"><?= $r['ajp_k'] > 0 ? number_format($r['ajp_k'], 0, ',', '.') : '-' ?></td>
                                        <!-- NSD -->
                                        <td class="text-right font-weight-bold"><?= $r['nsd_d'] > 0 ? number_format($r['nsd_d'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-right font-weight-bold"><?= $r['nsd_k'] > 0 ? number_format($r['nsd_k'], 0, ',', '.') : '-' ?></td>
                                        <!-- LR -->
                                        <td class="text-right text-danger"><?= $r['lr_d'] > 0 ? number_format($r['lr_d'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-right text-success"><?= $r['lr_k'] > 0 ? number_format($r['lr_k'], 0, ',', '.') : '-' ?></td>
                                        <!-- Neraca -->
                                        <td class="text-right text-primary"><?= $r['nr_d'] > 0 ? number_format($r['nr_d'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-right text-info"><?= $r['nr_k'] > 0 ? number_format($r['nr_k'], 0, ',', '.') : '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="font-weight-bold">
                            <!-- Baris Total Sebelum Laba/Rugi -->
                            <tr class="bg-light">
                                <td colspan="3" class="text-center text-uppercase">TOTAL</td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ns_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ns_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ajp_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ajp_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['nsd_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['nsd_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['lr_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['lr_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['nr_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['nr_k'], 0, ',', '.') ?></td>
                            </tr>

                            <!-- Baris Laba Bersih / Rugi Bersih -->
                            <tr class="table-warning">
                                <td colspan="3" class="text-center text-uppercase">
                                    <?= $dataLajur['isLaba'] ? 'LABA BERSIH PERIODE BERJALAN' : 'RUGI BERSIH PERIODE BERJALAN' ?>
                                </td>
                                <td colspan="6" class="text-center text-muted font-italic">-</td>
                                <!-- Laba Rugi penyeimbang -->
                                <td class="text-right text-danger">
                                    <?= $dataLajur['penyeimbang']['lr_d'] > 0 ? number_format($dataLajur['penyeimbang']['lr_d'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="text-right text-success">
                                    <?= $dataLajur['penyeimbang']['lr_k'] > 0 ? number_format($dataLajur['penyeimbang']['lr_k'], 0, ',', '.') : '-' ?>
                                </td>
                                <!-- Neraca penyeimbang -->
                                <td class="text-right text-primary">
                                    <?= $dataLajur['penyeimbang']['nr_d'] > 0 ? number_format($dataLajur['penyeimbang']['nr_d'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="text-right text-info">
                                    <?= $dataLajur['penyeimbang']['nr_k'] > 0 ? number_format($dataLajur['penyeimbang']['nr_k'], 0, ',', '.') : '-' ?>
                                </td>
                            </tr>

                            <!-- Baris Total Akhir Seimbang -->
                            <tr class="bg-dark text-white">
                                <td colspan="3" class="text-center text-uppercase">TOTAL SEIMBANG</td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ns_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ns_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ajp_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['ajp_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['nsd_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['totals']['nsd_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['finalTotals']['lr_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['finalTotals']['lr_k'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['finalTotals']['nr_d'], 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($dataLajur['finalTotals']['nr_k'], 0, ',', '.') ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-whitesmoke text-muted small d-flex justify-content-between align-items-center">
                <span>Hasil Usaha: <strong class="<?= $dataLajur['isLaba'] ? 'text-success' : 'text-danger' ?>">
                    <?= $dataLajur['isLaba'] ? 'LABA' : 'RUGI' ?> Rp <?= number_format(abs($dataLajur['labaBersih']), 0, ',', '.') ?>
                </strong></span>
                <span>Status Neraca Lajur: <strong class="text-success"><i class="fas fa-check-circle"></i> 10 Kolom Balance & Sesuai Kaidah Akuntansi</strong></span>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
