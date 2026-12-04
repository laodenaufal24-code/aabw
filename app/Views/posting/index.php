<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Posting (Buku Besar)</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Aktivitas</div>
            <div class="breadcrumb-item">Posting</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Posting -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-filter"></i> Filter Buku Besar</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('posting') ?>">
                    <div class="row align-items-end">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="font-weight-bold">Tanggal Awal</label>
                            <input type="date" class="form-control" name="tglawal" value="<?= esc($tglawal) ?>" required>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="font-weight-bold">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tglakhir" value="<?= esc($tglakhir) ?>" required>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="font-weight-bold">Pilih Akun</label>
                            <select name="kode_akun3" class="form-control select2">
                                <option value="">-- Semua Akun --</option>
                                <?php foreach ($dtakun3 as $a) : ?>
                                    <option value="<?= esc($a['kode_akun3']) ?>" <?= ((string)$kode_akun3 === (string)$a['kode_akun3']) ? 'selected' : '' ?>>
                                        <?= esc($a['kode_akun3']) ?> | <?= esc($a['nama_akun3']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-12 mb-3">
                            <button type="submit" class="btn btn-primary mr-1">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                            <button type="submit" formaction="<?= site_url('posting/postingpdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tampilan Buku Besar per Akun -->
        <?php if (empty($bukuBesar)) : ?>
            <div class="card">
                <div class="card-body text-center text-muted py-5">
                    <i class="fas fa-book-open fa-3x mb-3 text-secondary"></i>
                    <h5>Tidak Ada Data Posting / Buku Besar</h5>
                    <p>Tidak ditemukan mutasi transaksi pada rentang periode atau akun yang dipilih.</p>
                </div>
            </div>
        <?php else : ?>
            <?php foreach ($bukuBesar as $buku) : ?>
                <div class="card card-secondary mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary">
                            <i class="fas fa-folder-open mr-1"></i> Nama Akun: <strong><?= esc($buku['nama_akun3']) ?></strong>
                        </h5>
                        <h5 class="mb-0 text-dark">
                            No. Akun: <strong class="badge badge-primary px-3 py-2" style="font-size: 1rem;"><?= esc($buku['kode_akun3']) ?></strong>
                        </h5>
                    </div>
                    <div class="card-body p-3">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover mb-0">
                                <thead class="thead-light text-center">
                                    <tr>
                                        <th rowspan="2" style="width: 110px; vertical-align: middle;">Tanggal</th>
                                        <th rowspan="2" style="vertical-align: middle;">Keterangan</th>
                                        <th rowspan="2" style="width: 80px; vertical-align: middle;">Ref</th>
                                        <th rowspan="2" style="width: 140px; vertical-align: middle;">Debit (Rp)</th>
                                        <th rowspan="2" style="width: 140px; vertical-align: middle;">Kredit (Rp)</th>
                                        <th colspan="2" style="width: 280px;">Saldo (Rp)</th>
                                    </tr>
                                    <tr>
                                        <th style="width: 140px;">Debit</th>
                                        <th style="width: 140px;">Kredit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Saldo Awal (jika ada sebelum tglawal) -->
                                    <?php if ($buku['saldoAwal']['debit'] > 0 || $buku['saldoAwal']['kredit'] > 0) : ?>
                                        <tr class="bg-light font-italic">
                                            <td class="text-center"><?= date('d/m/Y', strtotime($tglawal)) ?></td>
                                            <td><strong>Saldo Awal</strong></td>
                                            <td class="text-center">-</td>
                                            <td class="text-right">-</td>
                                            <td class="text-right">-</td>
                                            <td class="text-right font-weight-bold">
                                                <?= $buku['saldoAwal']['debit'] > 0 ? number_format($buku['saldoAwal']['debit'], 0, ',', '.') : '-' ?>
                                            </td>
                                            <td class="text-right font-weight-bold">
                                                <?= $buku['saldoAwal']['kredit'] > 0 ? number_format($buku['saldoAwal']['kredit'], 0, ',', '.') : '-' ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                    <!-- Mutasi Berjalan -->
                                    <?php if (empty($buku['mutasi'])) : ?>
                                        <?php if ($buku['saldoAwal']['debit'] == 0 && $buku['saldoAwal']['kredit'] == 0) : ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">Tidak ada mutasi transaksi pada periode ini.</td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <?php
                                        $totDeb = 0;
                                        $totKre = 0;
                                        ?>
                                        <?php foreach ($buku['mutasi'] as $row) : ?>
                                            <?php
                                            $totDeb += $row['debit'];
                                            $totKre += $row['kredit'];
                                            ?>
                                            <tr>
                                                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                                <td><?= esc($row['ketjurnal'] ?: $row['deskripsi']) ?></td>
                                                <td class="text-center font-weight-bold"><?= esc($row['ref']) ?></td>
                                                <td class="text-right"><?= $row['debit'] > 0 ? number_format($row['debit'], 0, ',', '.') : '-' ?></td>
                                                <td class="text-right"><?= $row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '-' ?></td>
                                                <td class="text-right font-weight-bold">
                                                    <?= $row['saldo_debit'] > 0 ? number_format($row['saldo_debit'], 0, ',', '.') : '-' ?>
                                                </td>
                                                <td class="text-right font-weight-bold">
                                                    <?= $row['saldo_kredit'] > 0 ? number_format($row['saldo_kredit'], 0, ',', '.') : '-' ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light font-weight-bold">
                                        <td colspan="5" class="text-right">SALDO AKHIR:</td>
                                        <td class="text-right text-success">
                                            <?= $buku['isDebitNormal'] && $buku['saldoAkhir'] >= 0 ? 'Rp ' . number_format($buku['saldoAkhir'], 0, ',', '.') : '-' ?>
                                        </td>
                                        <td class="text-right text-success">
                                            <?= (!$buku['isDebitNormal']) && $buku['saldoAkhir'] >= 0 ? 'Rp ' . number_format($buku['saldoAkhir'], 0, ',', '.') : '-' ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
