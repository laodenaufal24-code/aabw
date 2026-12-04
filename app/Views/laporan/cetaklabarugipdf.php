<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            color: #222;
            margin: 25px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #222;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header h3 {
            margin: 0 0 4px 0;
            font-size: 13px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 6px 8px;
        }
        .tbl-border th, .tbl-border td {
            border: 1px solid #444;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-weight-bold { font-weight: bold; }
        .bg-head {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .bg-subtotal {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .border-top { border-top: 1px solid #333; }
        .border-double { border-top: 1px solid #333; border-bottom: 3px double #333; }
        .footer-ttd {
            margin-top: 35px;
            width: 100%;
        }
        .footer-ttd td {
            border: none;
            padding: 0;
            font-size: 11px;
        }
        .no-print {
            margin-bottom: 15px;
            text-align: right;
        }
        .btn-print {
            background-color: #007bff;
            color: white;
            padding: 7px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-print:hover {
            background-color: #0056b3;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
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
        <h3>LAPORAN LABA RUGI (INCOME STATEMENT)</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <table class="tbl-border">
        <thead>
            <tr class="bg-head">
                <th style="width: 15%; text-align: center;">KODE AKUN</th>
                <th>KETERANGAN AKUN</th>
                <th style="width: 28%; text-align: right;">JUMLAH (RP)</th>
            </tr>
        </thead>
        <tbody>
            <!-- PENDAPATAN -->
            <tr style="background-color: #f5f5f5; font-weight: bold;">
                <td colspan="3">A. PENDAPATAN USAHA</td>
            </tr>
            <?php foreach ($laporan['pendapatan'] as $p): ?>
                <tr>
                    <td class="text-center"><?= esc($p['kode']) ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <td class="text-right">Rp <?= number_format($p['saldo'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="bg-subtotal">
                <td colspan="2" class="text-right">TOTAL PENDAPATAN</td>
                <td class="text-right">Rp <?= number_format($laporan['totPendapatan'], 0, ',', '.') ?></td>
            </tr>

            <!-- BEBAN -->
            <tr style="background-color: #f5f5f5; font-weight: bold;">
                <td colspan="3">B. BEBAN USAHA</td>
            </tr>
            <?php foreach ($laporan['beban'] as $b): ?>
                <tr>
                    <td class="text-center"><?= esc($b['kode']) ?></td>
                    <td><?= esc($b['nama']) ?></td>
                    <td class="text-right">Rp <?= number_format($b['saldo'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="bg-subtotal">
                <td colspan="2" class="text-right">TOTAL BEBAN</td>
                <td class="text-right">Rp <?= number_format($laporan['totBeban'], 0, ',', '.') ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="border-double" style="font-weight: bold; font-size: 13px; background-color: #e9ecef;">
                <td colspan="2" class="text-right">
                    <?= $laporan['isLaba'] ? 'LABA BERSIH PERIODE BERJALAN' : 'RUGI BERSIH PERIODE BERJALAN' ?>
                </td>
                <td class="text-right">
                    Rp <?= number_format(abs($laporan['labaBersih']), 0, ',', '.') ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-ttd">
        <tr>
            <td style="width: 65%;"></td>
            <td style="text-align: center; width: 35%;">
                Bogor, <?= date('d F Y') ?><br>
                Disetujui Oleh,<br>
                <strong>Ketua / Bagian Keuangan</strong>
                <br><br><br><br>
                ( .................................................. )
            </td>
        </tr>
    </table>

</body>
</html>
