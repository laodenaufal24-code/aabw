<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header h3 {
            margin: 0 0 5px 0;
            font-size: 15px;
        }
        .header p {
            margin: 0;
            font-size: 12px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th {
            background-color: #f2f2f2;
            padding: 8px 6px;
            text-align: center;
            font-weight: bold;
        }
        td {
            padding: 6px 8px;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .indent { padding-left: 35px; }
        .keterangan-trx {
            background-color: #fafafa;
            font-style: italic;
            color: #555;
            padding-left: 20px;
        }
        .total-row {
            font-weight: bold;
            background-color: #f2f2f2;
        }
        .signature-table {
            border: none;
            margin-top: 35px;
            width: 100%;
        }
        .signature-table td {
            border: none;
            padding: 10px;
            text-align: center;
            width: 50%;
        }
        .no-print {
            margin-bottom: 15px;
            padding: 10px;
            background: #eef;
            border: 1px solid #ccd;
            border-radius: 4px;
        }
        .btn-print {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>
        <span style="margin-left: 10px; color: #555;">Gunakan opsi <em>"Save as PDF"</em> di jendela cetak browser untuk menyimpan PDF.</span>
    </div>

    <div class="header">
        <h2>SIA-AABW</h2>
        <h3>LAPORAN JURNAL UMUM</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 44%;">Nama Akun & Keterangan</th>
                <th style="width: 10%;">Ref</th>
                <th style="width: 16%;">Debit (Rp)</th>
                <th style="width: 16%;">Kredit (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataJurnal)) : ?>
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px;">
                        <em>Tidak ada transaksi pada periode ini.</em>
                    </td>
                </tr>
            <?php else : ?>
                <?php
                $totalDebit  = 0;
                $totalKredit = 0;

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
                            <td class="text-center">
                                <?= $idx === 0 ? esc($tglTransaksi) : '' ?>
                            </td>
                            <td class="<?= $isKreditRow ? 'indent' : '' ?>" style="<?= $isKreditRow ? '' : 'font-weight: bold;' ?>">
                                <?= esc($item['nama_akun3']) ?>
                            </td>
                            <td class="text-center"><?= esc($item['kode_akun3']) ?></td>
                            <td class="text-right"><?= $deb > 0 ? number_format($deb, 0, ',', '.') : '-' ?></td>
                            <td class="text-right"><?= $kre > 0 ? number_format($kre, 0, ',', '.') : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td></td>
                        <td colspan="4" class="keterangan-trx">
                            (<?= esc($firstItem['ketjurnal'] ?: $firstItem['deskripsi']) ?> - No: <?= esc($firstItem['kwitansi']) ?>)
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($dataJurnal)) : ?>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-center">TOTAL</td>
                    <td class="text-right">Rp <?= number_format($totalDebit, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($totalKredit, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br><br><br><br><br>
                <strong>( Pimpinan / Manajer )</strong>
            </td>
            <td>
                Dibuat Oleh,<br><br><br><br><br>
                <strong>( Bagian Akuntansi )</strong>
            </td>
        </tr>
    </table>

</body>
</html>
