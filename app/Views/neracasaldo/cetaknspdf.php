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
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-weight-bold { font-weight: bold; }
        .bg-total {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .footer-ttd {
            margin-top: 40px;
            width: 100%;
        }
        .footer-ttd td {
            border: none;
            padding: 0;
        }
        .no-print {
            margin-bottom: 20px;
            text-align: right;
        }
        .btn-print {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-print:hover {
            background-color: #0056b3;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">
            &#128438; Cetak / Simpan ke PDF
        </button>
    </div>

    <div class="header">
        <h2>KOPERASI MAHASISWA KOMAK-TI-IPB</h2>
        <h3>LAPORAN NERACA SALDO</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px;">NO</th>
                <th style="width: 120px;">KODE AKUN</th>
                <th>NAMA AKUN</th>
                <th style="width: 160px;">DEBIT (RP)</th>
                <th style="width: 160px;">KREDIT (RP)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataNeracaSaldo['rows'])): ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($dataNeracaSaldo['rows'] as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center font-weight-bold"><?= esc($row['kode_akun3']) ?></td>
                        <td><?= esc($row['nama_akun3']) ?></td>
                        <td class="text-right">
                            <?= $row['debit'] > 0 ? number_format($row['debit'], 0, ',', '.') : '-' ?>
                        </td>
                        <td class="text-right">
                            <?= $row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '-' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-total">
                <td colspan="3" class="text-center">TOTAL</td>
                <td class="text-right">Rp <?= number_format($dataNeracaSaldo['totalDebit'], 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($dataNeracaSaldo['totalKredit'], 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-ttd">
        <tr>
            <td style="width: 65%;"></td>
            <td style="text-align: center; width: 35%;">
                Bogor, <?= date('d F Y') ?><br>
                Mengetahui,<br>
                <strong>Bendahara / Bagian Keuangan</strong>
                <br><br><br><br>
                ( .................................................. )
            </td>
        </tr>
    </table>

</body>
</html>
