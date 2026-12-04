<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #222;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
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
        .container-skontro {
            width: 100%;
            display: table;
            table-layout: fixed;
            margin-bottom: 20px;
        }
        .kolom-kiri {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 15px;
            border-right: 1px dashed #777;
        }
        .kolom-kanan {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-left: 15px;
        }
        table.tbl-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.tbl-data th, table.tbl-data td {
            padding: 5px 4px;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            border-bottom: 1.5px solid #333;
            padding-bottom: 4px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        .sub-title {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
            margin-bottom: 4px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-weight-bold { font-weight: bold; }
        .border-top { border-top: 1px solid #333; }
        .border-double { border-top: 1px solid #333; border-bottom: 3px double #333; }
        .total-box {
            background-color: #f2f2f2;
            font-weight: bold;
            padding: 8px 6px;
            margin-top: 15px;
            border-top: 1px solid #333;
            border-bottom: 3px double #333;
        }
        .footer-ttd {
            margin-top: 30px;
            width: 100%;
        }
        .footer-ttd td {
            border: none;
            padding: 0;
            font-size: 10.5px;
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
        <h3>LAPORAN POSISI KEUANGAN (NERACA)</h3>
        <p>Per <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <div class="container-skontro">
        <!-- AKTIVA -->
        <div class="kolom-kiri">
            <div class="section-title">AKTIVA (ASET)</div>

            <div class="sub-title">Aktiva Lancar:</div>
            <table class="tbl-data">
                <tbody>
                    <?php foreach ($laporan['aktivaLancar'] as $al): ?>
                        <tr>
                            <td style="width: 20%; color: #666;"><?= esc($al['kode']) ?></td>
                            <td><?= esc($al['nama']) ?></td>
                            <td class="text-right" style="width: 35%;">Rp <?= number_format($al['saldo'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="font-weight-bold border-top">
                        <td colspan="2">Jumlah Aktiva Lancar</td>
                        <td class="text-right">Rp <?= number_format($laporan['totAktivaLancar'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="sub-title">Aktiva Tetap:</div>
            <table class="tbl-data">
                <tbody>
                    <?php foreach ($laporan['aktivaTetap'] as $at): ?>
                        <tr>
                            <td style="width: 20%; color: #666;"><?= esc($at['kode']) ?></td>
                            <td><?= esc($at['nama']) ?></td>
                            <td class="text-right" style="width: 35%;">
                                <?= !empty($at['is_kontra']) ? '(Rp ' . number_format(abs($at['saldo']), 0, ',', '.') . ')' : 'Rp ' . number_format($at['saldo'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="font-weight-bold border-top">
                        <td colspan="2">Jumlah Aktiva Tetap (Netto)</td>
                        <td class="text-right">Rp <?= number_format($laporan['totAktivaTetap'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <table class="tbl-data" style="margin-top: 30px;">
                <tr class="font-weight-bold border-double" style="font-size: 12px; background-color: #f7f7f7;">
                    <td colspan="2" style="padding: 7px 4px;">TOTAL AKTIVA</td>
                    <td class="text-right" style="padding: 7px 4px;">Rp <?= number_format($laporan['totAktiva'], 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <!-- KEWAJIBAN & EKUITAS -->
        <div class="kolom-kanan">
            <div class="section-title">KEWAJIBAN & EKUITAS</div>

            <div class="sub-title">Kewajiban (Utang):</div>
            <table class="tbl-data">
                <tbody>
                    <?php if (empty($laporan['kewajiban'])): ?>
                        <tr><td colspan="3" style="font-style: italic; color: #777;">Tidak ada saldo utang</td></tr>
                    <?php else: ?>
                        <?php foreach ($laporan['kewajiban'] as $kw): ?>
                            <tr>
                                <td style="width: 20%; color: #666;"><?= esc($kw['kode']) ?></td>
                                <td><?= esc($kw['nama']) ?></td>
                                <td class="text-right" style="width: 35%;">Rp <?= number_format($kw['saldo'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr class="font-weight-bold border-top">
                        <td colspan="2">Jumlah Kewajiban</td>
                        <td class="text-right">Rp <?= number_format($laporan['totKewajiban'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="sub-title">Ekuitas (Modal):</div>
            <table class="tbl-data">
                <tbody>
                    <tr>
                        <td style="width: 20%; color: #666;">3101</td>
                        <td>Modal Pemilik (Awal)</td>
                        <td class="text-right" style="width: 35%;">Rp <?= number_format($laporan['modalAwal'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td style="color: #666;">-</td>
                        <td><?= $laporan['isLaba'] ? 'Laba Bersih Berjalan' : 'Rugi Bersih Berjalan' ?></td>
                        <td class="text-right">
                            <?= $laporan['isLaba'] ? 'Rp ' . number_format($laporan['labaBersih'], 0, ',', '.') : '(Rp ' . number_format(abs($laporan['labaBersih']), 0, ',', '.') . ')' ?>
                        </td>
                    </tr>
                    <?php if ($laporan['prive'] > 0): ?>
                        <tr>
                            <td style="color: #666;">3201</td>
                            <td>Prive Pemilik</td>
                            <td class="text-right">(Rp <?= number_format($laporan['prive'], 0, ',', '.') ?>)</td>
                        </tr>
                    <?php endif; ?>
                    <tr class="font-weight-bold border-top">
                        <td colspan="2">Jumlah Ekuitas (Modal Akhir)</td>
                        <td class="text-right">Rp <?= number_format($laporan['modalAkhir'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <table class="tbl-data" style="margin-top: 30px;">
                <tr class="font-weight-bold border-double" style="font-size: 12px; background-color: #f7f7f7;">
                    <td colspan="2" style="padding: 7px 4px;">TOTAL KEWAJIBAN & EKUITAS</td>
                    <td class="text-right" style="padding: 7px 4px;">Rp <?= number_format($laporan['totPasiva'], 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>
    </div>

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
