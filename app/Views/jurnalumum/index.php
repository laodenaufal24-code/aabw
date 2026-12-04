<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Jurnal Umum</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Aktivitas</div>
            <div class="breadcrumb-item">Jurnal Umum</div>
        </div>
    </div>

    <div class="section-body">
        <!-- Card Filter Periode -->
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-calendar-alt"></i> Filter Periode Jurnal</h4>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('jurnalumum') ?>">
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
                            <button type="submit" formaction="<?= site_url('jurnalumum/cetakjupdf') ?>" formtarget="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Tabel Jurnal Umum -->
        <div class="card">
            <div class="card-header">
                <h4>DATA JURNAL UMUM</h4>
                <div class="card-header-action">
                    <span class="badge badge-light">Periode: <?= date('d/m/Y', strtotime($tglawal)) ?> s.d. <?= date('d/m/Y', strtotime($tglakhir)) ?></span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width: 130px;">Tanggal</th>
                                <th>Keterangan / Nama Akun</th>
                                <th style="width: 100px;">Ref</th>
                                <th style="width: 170px;" class="text-right">Debit (Rp)</th>
                                <th style="width: 170px;" class="text-right">Kredit (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataJurnal)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <em>Tidak ada data transaksi pada rentang periode yang dipilih.</em>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php
                                $totalDebit  = 0;
                                $totalKredit = 0;

                                // Kelompokkan data per id_transaksi
                                $grouped = [];
                                foreach ($dataJurnal as $row) {
                                    $grouped[$row['id_transaksi']][] = $row;
                                }
                                ?>

                                <?php foreach ($grouped as $idTrx => $items) : ?>
                                    <?php
                                    $firstItem = $items[0];
                                    $tglTransaksi = date('d/m/Y', strtotime($firstItem['tanggal']));
                                    ?>
                                    <?php foreach ($items as $idx => $item) : ?>
                                        <?php
                                        $deb = (float) $item['debit'];
                                        $kre = (float) $item['kredit'];
                                        $totalDebit  += $deb;
                                        $totalKredit += $kre;
                                        $isKreditRow = ($kre > 0 && $deb == 0);
                                        ?>
                                        <tr>
                                            <td class="text-center font-weight-bold">
                                                <?= $idx === 0 ? esc($tglTransaksi) : '' ?>
                                            </td>
                                            <td style="<?= $isKreditRow ? 'padding-left: 45px;' : 'font-weight: 600;' ?>">
                                                <?= esc($item['nama_akun3']) ?>
                                            </td>
                                            <td class="text-center">
                                                <?= esc($item['kode_akun3']) ?>
                                            </td>
                                            <td class="text-right">
                                                <?= $deb > 0 ? number_format($deb, 0, ',', '.') : '-' ?>
                                            </td>
                                            <td class="text-right">
                                                <?= $kre > 0 ? number_format($kre, 0, ',', '.') : '-' ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <!-- Keterangan Transaksi -->
                                    <tr style="background-color: #fafbfc;">
                                        <td></td>
                                        <td colspan="4" class="text-muted font-italic pl-3" style="font-size: 0.88rem;">
                                            (<?= esc($firstItem['ketjurnal'] ?: $firstItem['deskripsi']) ?> - Bukti: <?= esc($firstItem['kwitansi']) ?>)
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($dataJurnal)) : ?>
                            <tfoot>
                                <tr class="font-weight-bold bg-light" style="font-size: 1rem;">
                                    <td colspan="3" class="text-center">JUMLAH</td>
                                    <td class="text-right">Rp <?= number_format($totalDebit, 0, ',', '.') ?></td>
                                    <td class="text-right">Rp <?= number_format($totalKredit, 0, ',', '.') ?></td>
                                </tr>
                                <tr class="text-center">
                                    <td colspan="5">
                                        <?php if (abs($totalDebit - $totalKredit) < 0.01 && $totalDebit > 0) : ?>
                                            <span class="badge badge-success px-3 py-2"><i class="fas fa-check-circle"></i> Status: BALANCE (Seimbang)</span>
                                        <?php else : ?>
                                            <span class="badge badge-danger px-3 py-2"><i class="fas fa-exclamation-triangle"></i> Status: UNBALANCED (Tidak Seimbang)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
