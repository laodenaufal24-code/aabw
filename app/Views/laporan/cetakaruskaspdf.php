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
        .bg-sub {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .footer-note {
            margin-top: 30px;
            font-size: 11px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 10mm;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak Browser -->
    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 7px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 13px;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" style="padding: 7px 16px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; margin-left: 5px;">
            ✕ Tutup
        </button>
    </div>

    <!-- Header Dokumen -->
    <div class="header">
        <h2>KOMAK - TI IPB</h2>
        <h3>LAPORAN ARUS KAS (CASH FLOW STATEMENT)</h3>
        <p>Periode: <?= date('d F Y', strtotime($tglawal)) ?> s.d. <?= date('d F Y', strtotime($tglakhir)) ?></p>
    </div>

    <!-- Tabel Laporan Arus Kas -->
    <table class="tbl-border">
        <thead>
            <tr class="bg-head text-center">
                <th style="width: 70%;">Keterangan Aktivitas Arus Kas</th>
                <th style="width: 30%;">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <!-- 1. ARUS KAS OPERASIONAL -->
            <tr class="bg-head font-weight-bold">
                <td colspan="2">A. ARUS KAS DARI AKTIVITAS OPERASIONAL</td>
            </tr>
            <?php if (empty($aruskas['operasional'])): ?>
                <tr>
                    <td style="padding-left: 20px;"><em>Tidak ada mutasi arus kas operasional</em></td>
                    <td class="text-right">0</td>
                </tr>
            <?php else: ?>
                <?php foreach ($aruskas['operasional'] as $op): ?>
                    <tr>
                        <td style="padding-left: 20px;">
                            <?= esc($op['keterangan']) ?>
                            <small style="color: #666; display: block;">Tanggal: <?= date('d/m/Y', strtotime($op['tanggal'])) ?> | Akun: <?= esc($op['akun_lawan']) ?></small>
                        </td>
                        <td class="text-right">
                            <?= $op['net'] < 0 ? '(' . number_format(abs($op['net']), 0, ',', '.') . ')' : number_format($op['net'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <tr class="bg-sub font-weight-bold">
                <td style="padding-left: 15px;">Arus Kas Bersih dari Aktivitas Operasional</td>
                <td class="text-right">
                    <?= $aruskas['totOperasional'] < 0 ? '(' . number_format(abs($aruskas['totOperasional']), 0, ',', '.') . ')' : number_format($aruskas['totOperasional'], 0, ',', '.') ?>
                </td>
            </tr>

            <!-- 2. ARUS KAS INVESTASI -->
            <tr class="bg-head font-weight-bold">
                <td colspan="2">B. ARUS KAS DARI AKTIVITAS INVESTASI</td>
            </tr>
            <?php if (empty($aruskas['investasi'])): ?>
                <tr>
                    <td style="padding-left: 20px;"><em>Tidak ada mutasi arus kas investasi tunai</em></td>
                    <td class="text-right">0</td>
                </tr>
            <?php else: ?>
                <?php foreach ($aruskas['investasi'] as $inv): ?>
                    <tr>
                        <td style="padding-left: 20px;">
                            <?= esc($inv['keterangan']) ?>
                            <small style="color: #666; display: block;">Tanggal: <?= date('d/m/Y', strtotime($inv['tanggal'])) ?> | Akun: <?= esc($inv['akun_lawan']) ?></small>
                        </td>
                        <td class="text-right">
                            <?= $inv['net'] < 0 ? '(' . number_format(abs($inv['net']), 0, ',', '.') . ')' : number_format($inv['net'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <tr class="bg-sub font-weight-bold">
                <td style="padding-left: 15px;">Arus Kas Bersih dari Aktivitas Investasi</td>
                <td class="text-right">
                    <?= $aruskas['totInvestasi'] < 0 ? '(' . number_format(abs($aruskas['totInvestasi']), 0, ',', '.') . ')' : number_format($aruskas['totInvestasi'], 0, ',', '.') ?>
                </td>
            </tr>

            <!-- 3. ARUS KAS PENDANAAN -->
            <tr class="bg-head font-weight-bold">
                <td colspan="2">C. ARUS KAS DARI AKTIVITAS PENDANAAN</td>
            </tr>
            <?php if (empty($aruskas['pendanaan'])): ?>
                <tr>
                    <td style="padding-left: 20px;"><em>Tidak ada mutasi arus kas pendanaan</em></td>
                    <td class="text-right">0</td>
                </tr>
            <?php else: ?>
                <?php foreach ($aruskas['pendanaan'] as $pen): ?>
                    <tr>
                        <td style="padding-left: 20px;">
                            <?= esc($pen['keterangan']) ?>
                            <small style="color: #666; display: block;">Tanggal: <?= date('d/m/Y', strtotime($pen['tanggal'])) ?> | Akun: <?= esc($pen['akun_lawan']) ?></small>
                        </td>
                        <td class="text-right">
                            <?= $pen['net'] < 0 ? '(' . number_format(abs($pen['net']), 0, ',', '.') . ')' : number_format($pen['net'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <tr class="bg-sub font-weight-bold">
                <td style="padding-left: 15px;">Arus Kas Bersih dari Aktivitas Pendanaan</td>
                <td class="text-right">
                    <?= $aruskas['totPendanaan'] < 0 ? '(' . number_format(abs($aruskas['totPendanaan']), 0, ',', '.') . ')' : number_format($aruskas['totPendanaan'], 0, ',', '.') ?>
                </td>
            </tr>

            <!-- REKONSILIASI KAS -->
            <tr class="bg-sub font-weight-bold">
                <td>Kenaikan (Penurunan) Kas Bersih</td>
                <td class="text-right">
                    <?= $aruskas['kenaikanKas'] < 0 ? '(' . number_format(abs($aruskas['kenaikanKas']), 0, ',', '.') . ')' : number_format($aruskas['kenaikanKas'], 0, ',', '.') ?>
                </td>
            </tr>
            <tr class="font-weight-bold">
                <td>Saldo Kas Awal Periode</td>
                <td class="text-right">
                    <?= number_format($aruskas['saldoAwalKas'], 0, ',', '.') ?>
                </td>
            </tr>
            <tr class="bg-head font-weight-bold" style="font-size: 12px;">
                <td>SALDO KAS AKHIR PERIODE</td>
                <td class="text-right">
                    Rp <?= number_format($aruskas['saldoAkhirKas'], 0, ',', '.') ?>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-note">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>

</body>
</html>
