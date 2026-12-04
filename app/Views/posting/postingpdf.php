<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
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
        .account-header {
            margin-top: 25px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: bold;
        }
        .account-title {
            float: left;
        }
        .account-code {
            float: right;
        }
        .clear {
            clear: both;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th {
            background-color: #f2f2f2;
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
        }
        td {
            padding: 5px 6px;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row {
            font-weight: bold;
            background-color: #f2f2f2;
        }
        .signature-table {
            border: none;
            margin-top: 35px;
            width: 100%;
            page-break-inside: avoid;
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
        <h3>LAPORAN POSTING (BUKU BESAR)</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <?php if (empty($bukuBesar)) : ?>
        <p class="text-center" style="padding: 30px;"><em>Tidak ada data mutasi buku besar pada periode yang dipilih.</em></p>
    <?php else : ?>
        <?php foreach ($bukuBesar as $buku) : ?>
            <div class="account-header">
                <span class="account-title">Nama Akun: <?= esc($buku['nama_akun3']) ?></span>
                <span class="account-code">No. Akun: <?= esc($buku['kode_akun3']) ?></span>
            </div>
            <div class="clear"></div>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 12%;">Tanggal</th>
                        <th rowspan="2" style="width: 38%;">Keterangan</th>
                        <th rowspan="2" style="width: 8%;">Ref</th>
                        <th rowspan="2" style="width: 14%;">Debit (Rp)</th>
                        <th rowspan="2" style="width: 14%;">Kredit (Rp)</th>
                        <th colspan="2" style="width: 28%;">Saldo (Rp)</th>
                    </tr>
                    <tr>
                        <th style="width: 14%;">Debit</th>
                        <th style="width: 14%;">Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($buku['saldoAwal']['debit'] > 0 || $buku['saldoAwal']['kredit'] > 0) : ?>
                        <tr style="background-color: #fafafa; font-style: italic;">
                            <td class="text-center"><?= date('d/m/Y', strtotime($tglawal)) ?></td>
                            <td><strong>Saldo Awal</strong></td>
                            <td class="text-center">-</td>
                            <td class="text-right">-</td>
                            <td class="text-right">-</td>
                            <td class="text-right"><?= $buku['saldoAwal']['debit'] > 0 ? number_format($buku['saldoAwal']['debit'], 0, ',', '.') : '-' ?></td>
                            <td class="text-right"><?= $buku['saldoAwal']['kredit'] > 0 ? number_format($buku['saldoAwal']['kredit'], 0, ',', '.') : '-' ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php if (empty($buku['mutasi'])) : ?>
                        <?php if ($buku['saldoAwal']['debit'] == 0 && $buku['saldoAwal']['kredit'] == 0) : ?>
                            <tr>
                                <td colspan="7" class="text-center" style="padding: 10px;"><em>Tidak ada mutasi transaksi pada periode ini.</em></td>
                            </tr>
                        <?php endif; ?>
                    <?php else : ?>
                        <?php foreach ($buku['mutasi'] as $row) : ?>
                            <tr>
                                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= esc($row['ketjurnal'] ?: $row['deskripsi']) ?></td>
                                <td class="text-center"><?= esc($row['ref']) ?></td>
                                <td class="text-right"><?= $row['debit'] > 0 ? number_format($row['debit'], 0, ',', '.') : '-' ?></td>
                                <td class="text-right"><?= $row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '-' ?></td>
                                <td class="text-right"><?= $row['saldo_debit'] > 0 ? number_format($row['saldo_debit'], 0, ',', '.') : '-' ?></td>
                                <td class="text-right"><?= $row['saldo_kredit'] > 0 ? number_format($row['saldo_kredit'], 0, ',', '.') : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="5" class="text-right">SALDO AKHIR:</td>
                        <td class="text-right">
                            <?= $buku['isDebitNormal'] && $buku['saldoAkhir'] >= 0 ? number_format($buku['saldoAkhir'], 0, ',', '.') : '-' ?>
                        </td>
                        <td class="text-right">
                            <?= (!$buku['isDebitNormal']) && $buku['saldoAkhir'] >= 0 ? number_format($buku['saldoAkhir'], 0, ',', '.') : '-' ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        <?php endforeach; ?>
    <?php endif; ?>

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
