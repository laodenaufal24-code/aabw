<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('penyesuaian') ?>" class="btn btn-primary">Back</a>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Detail Data Penyesuaian</h4>
                <div class="card-header-action">
                    <a href="<?= site_url('penyesuaian/edit/' . $dtpenyesuaian->id_penyesuaian) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-pencil-alt"></i> Edit Penyesuaian
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <table class="table table-sm table-borderless mb-4" style="max-width: 600px;">
                    <tr>
                        <td style="width: 190px;" class="font-weight-bold">Tanggal</td>
                        <td style="width: 20px;">:</td>
                        <td><?= esc($dtpenyesuaian->tanggal) ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Deskripsi</td>
                        <td>:</td>
                        <td><?= esc($dtpenyesuaian->deskripsi) ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Nilai Yang Disesuaikan</td>
                        <td>:</td>
                        <td><?= number_format((float) $dtpenyesuaian->nilai, 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Waktu Disesuaikan</td>
                        <td>:</td>
                        <td><?= esc($dtpenyesuaian->waktu) ?> Bulan</td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Jumlah Disesuaikan</td>
                        <td>:</td>
                        <td><?= number_format((float) $dtpenyesuaian->jumlah, 0, ',', '.') ?></td>
                    </tr>
                </table>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-md">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Kode Akun</th>
                                <th>Nama Akun</th>
                                <th class="text-right">Debit</th>
                                <th class="text-right">Kredit</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalDebit  = 0;
                            $totalKredit = 0;
                            ?>
                            <?php if (empty($dtnilaipenyesuaian)) : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Tidak ada rincian nilai penyesuaian.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($dtnilaipenyesuaian as $key => $item) : ?>
                                    <?php
                                    $totalDebit  += (float) $item->debit;
                                    $totalKredit += (float) $item->kredit;
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $key + 1 ?></td>
                                        <td><?= esc($item->kode_akun3) ?></td>
                                        <td><?= esc($item->nama_akun3) ?></td>
                                        <td class="text-right"><?= number_format((float) $item->debit, 0, ',', '.') ?></td>
                                        <td class="text-right"><?= number_format((float) $item->kredit, 0, ',', '.') ?></td>
                                        <td><?= esc($item->status) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold bg-light">
                                <td colspan="3" class="text-right">Total</td>
                                <td class="text-right"><?= number_format($totalDebit, 0, ',', '.') ?></td>
                                <td class="text-right"><?= number_format($totalKredit, 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($totalDebit == $totalKredit && $totalDebit > 0) : ?>
                                        <span class="badge badge-success">Balance</span>
                                    <?php else : ?>
                                        <span class="badge badge-danger">Unbalanced</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
