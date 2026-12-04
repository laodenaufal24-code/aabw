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
            padding: 7px 10px;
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
        <h3>LAPORAN PERUBAHAN MODAL (STATEMENT OF CHANGES IN EQUITY)</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <table class="tbl-border">
        <thead>
            <tr class="bg-head">
                <th style="text-align: left;">KETERANGAN PERUBAHAN EKUITAS</th>
                <th style="width: 30%; text-align: right;">JUMLAH (RP)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Modal Awal Pemilik</strong> (Per <?= date('d F Y', strtotime($tglawal)) ?>)</td>
                <td class="text-right font-weight-bold">Rp <?= number_format($laporan['modalAwal'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td><?= $laporan['isLaba'] ? 'Laba Bersih Periode Berjalan' : 'Rugi Bersih Periode Berjalan' ?></td>
                <td class="text-right">
                    <?= $laporan['isLaba'] ? 'Rp ' . number_format($laporan['labaBersih'], 0, ',', '.') : '(Rp ' . number_format(abs($laporan['labaBersih']), 0, ',', '.') . ')' ?>
                </td>
            </tr>
            <?php if ($laporan['prive'] > 0): ?>
                <tr>
                    <td>Prive Pemilik</td>
                    <td class="text-right">(Rp <?= number_format($laporan['prive'], 0, ',', '.') ?>)</td>
                </tr>
            <?php endif; ?>
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td><?= ($laporan['labaBersih'] - $laporan['prive'] >= 0) ? 'Penambahan Modal Bersih' : 'Pengurangan Modal Bersih' ?></td>
                <td class="text-right">Rp <?= number_format($laporan['labaBersih'] - $laporan['prive'], 0, ',', '.') ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="border-double" style="font-weight: bold; font-size: 12.5px; background-color: #e9ecef;">
                <td>MODAL AKHIR PEMILIK (Per <?= date('d F Y', strtotime($tglakhir)) ?>)</td>
                <td class="text-right">Rp <?= number_format($laporan['modalAkhir'], 0, ',', '.') ?></td>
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
