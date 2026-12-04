<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        @page {
            size: landscape;
            margin: 10mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #222;
            margin: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 18px;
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
            margin-bottom: 15px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th {
            background-color: #f0f0f0;
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 9.5px;
        }
        td {
            padding: 4px 5px;
            vertical-align: middle;
            font-size: 9.5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-weight-bold { font-weight: bold; }
        .bg-subtotal {
            background-color: #f7f7f7;
            font-weight: bold;
        }
        .bg-laba {
            background-color: #fff3cd;
            font-weight: bold;
        }
        .bg-final {
            background-color: #e2e3e5;
            font-weight: bold;
        }
        .footer-ttd {
            margin-top: 25px;
            width: 100%;
        }
        .footer-ttd td {
            border: none;
            padding: 0;
            font-size: 10px;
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
            &#128438; Cetak / Simpan ke PDF (Landscape)
        </button>
    </div>

    <div class="header">
        <h2>KOPERASI MAHASISWA KOMAK-TI-IPB</h2>
        <h3>NERACA LAJUR (WORKSHEET 10 KOLOM)</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 25px;">NO</th>
                <th rowspan="2" style="width: 50px;">KODE</th>
                <th rowspan="2">NAMA AKUN</th>
                <th colspan="2">NERACA SALDO</th>
                <th colspan="2">PENYESUAIAN</th>
                <th colspan="2">NS DISESUAIKAN</th>
                <th colspan="2">LABA RUGI</th>
                <th colspan="2">NERACA</th>
            </tr>
            <tr>
                <th style="width: 65px;">DEBIT</th>
                <th style="width: 65px;">KREDIT</th>
                <th style="width: 65px;">DEBIT</th>
                <th style="width: 65px;">KREDIT</th>
                <th style="width: 65px;">DEBIT</th>
                <th style="width: 65px;">KREDIT</th>
                <th style="width: 65px;">DEBIT</th>
                <th style="width: 65px;">KREDIT</th>
                <th style="width: 65px;">DEBIT</th>
                <th style="width: 65px;">KREDIT</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataLajur['rows'])): ?>
                <tr>
                    <td colspan="13" class="text-center">Tidak ada data transaksi/penyesuaian pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($dataLajur['rows'] as $r): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center font-weight-bold"><?= esc($r['kode_akun3']) ?></td>
                        <td><?= esc($r['nama_akun3']) ?></td>
                        <!-- NS -->
                        <td class="text-right"><?= $r['ns_d'] > 0 ? number_format($r['ns_d'], 0, ',', '.') : '-' ?></td>
                        <td class="text-right"><?= $r['ns_k'] > 0 ? number_format($r['ns_k'], 0, ',', '.') : '-' ?></td>
                        <!-- AJP -->
                        <td class="text-right"><?= $r['ajp_d'] > 0 ? number_format($r['ajp_d'], 0, ',', '.') : '-' ?></td>
                        <td class="text-right"><?= $r['ajp_k'] > 0 ? number_format($r['ajp_k'], 0, ',', '.') : '-' ?></td>
                        <!-- NSD -->
                        <td class="text-right"><?= $r['nsd_d'] > 0 ? number_format($r['nsd_d'], 0, ',', '.') : '-' ?></td>
                        <td class="text-right"><?= $r['nsd_k'] > 0 ? number_format($r['nsd_k'], 0, ',', '.') : '-' ?></td>
                        <!-- LR -->
                        <td class="text-right"><?= $r['lr_d'] > 0 ? number_format($r['lr_d'], 0, ',', '.') : '-' ?></td>
                        <td class="text-right"><?= $r['lr_k'] > 0 ? number_format($r['lr_k'], 0, ',', '.') : '-' ?></td>
                        <!-- Neraca -->
                        <td class="text-right"><?= $r['nr_d'] > 0 ? number_format($r['nr_d'], 0, ',', '.') : '-' ?></td>
                        <td class="text-right"><?= $r['nr_k'] > 0 ? number_format($r['nr_k'], 0, ',', '.') : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <!-- Total sebelum Laba/Rugi -->
            <tr class="bg-subtotal">
                <td colspan="3" class="text-center">TOTAL</td>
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

            <!-- Laba Bersih / Rugi Bersih -->
            <tr class="bg-laba">
                <td colspan="3" class="text-center">
                    <?= $dataLajur['isLaba'] ? 'LABA BERSIH' : 'RUGI BERSIH' ?>
                </td>
                <td colspan="6" class="text-center">-</td>
                <td class="text-right"><?= $dataLajur['penyeimbang']['lr_d'] > 0 ? number_format($dataLajur['penyeimbang']['lr_d'], 0, ',', '.') : '-' ?></td>
                <td class="text-right"><?= $dataLajur['penyeimbang']['lr_k'] > 0 ? number_format($dataLajur['penyeimbang']['lr_k'], 0, ',', '.') : '-' ?></td>
                <td class="text-right"><?= $dataLajur['penyeimbang']['nr_d'] > 0 ? number_format($dataLajur['penyeimbang']['nr_d'], 0, ',', '.') : '-' ?></td>
                <td class="text-right"><?= $dataLajur['penyeimbang']['nr_k'] > 0 ? number_format($dataLajur['penyeimbang']['nr_k'], 0, ',', '.') : '-' ?></td>
            </tr>

            <!-- Total Akhir Seimbang -->
            <tr class="bg-final">
                <td colspan="3" class="text-center">TOTAL SEIMBANG</td>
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

    <table class="footer-ttd">
        <tr>
            <td style="width: 70%;"></td>
            <td style="text-align: center; width: 30%;">
                Bogor, <?= date('d F Y') ?><br>
                Mengetahui,<br>
                <strong>Bagian Akuntansi & Keuangan</strong>
                <br><br><br><br>
                ( .................................................. )
            </td>
        </tr>
    </table>

</body>
</html>
