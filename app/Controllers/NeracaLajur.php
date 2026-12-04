<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;

class NeracaLajur extends BaseController
{
    protected $objTransaksi;

    public function __construct()
    {
        $this->objTransaksi = new ModelTransaksi();
    }

    /**
     * Tampilan utama Neraca Lajur (10 Kolom)
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $minTglTr = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $minTglPy = $db->table('tbl_penyesuaian')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $minTgl = min(array_filter([$minTglTr, $minTglPy])) ?: date('Y-m-01');

        $maxTglTr = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');
        $maxTglPy = $db->table('tbl_penyesuaian')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');
        $maxTgl = max(array_filter([$maxTglTr, $maxTglPy])) ?: date('Y-m-t');

        $tglawal  = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir = $this->request->getVar('tglakhir') ?: $maxTgl;

        $dataLajur = $this->generateNeracaLajur($tglawal, $tglakhir);

        $data = [
            'title'     => 'Neraca Lajur',
            'tglawal'   => $tglawal,
            'tglakhir'  => $tglakhir,
            'dataLajur' => $dataLajur,
        ];

        return view('neracalajur/index', $data);
    }

    /**
     * Cetak Neraca Lajur (PDF / Print View)
     */
    public function cetaknlpdf()
    {
        $db = \Config\Database::connect();
        $minTglTr = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $minTglPy = $db->table('tbl_penyesuaian')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $minTgl = min(array_filter([$minTglTr, $minTglPy])) ?: date('Y-m-01');

        $maxTglTr = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');
        $maxTglPy = $db->table('tbl_penyesuaian')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');
        $maxTgl = max(array_filter([$maxTglTr, $maxTglPy])) ?: date('Y-m-t');

        $tglawal  = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir = $this->request->getVar('tglakhir') ?: $maxTgl;

        $dataLajur = $this->generateNeracaLajur($tglawal, $tglakhir);

        $data = [
            'title'     => 'Laporan Neraca Lajur (Worksheet)',
            'tglawal'   => $tglawal,
            'tglakhir'  => $tglakhir,
            'dataLajur' => $dataLajur,
        ];

        return view('neracalajur/cetaknlpdf', $data);
    }

    /**
     * Menghitung kertas kerja 10 Kolom (NS, Penyesuaian, NSD, Laba Rugi, Neraca Akhir)
     */
    private function generateNeracaLajur($tglawal, $tglakhir)
    {
        $akuns    = $this->objTransaksi->ambil_akun3();
        $sumTrans = $this->objTransaksi->get_sum_transaksi_per_akun($tglawal, $tglakhir);
        $sumAjp   = $this->objTransaksi->get_sum_penyesuaian_per_akun($tglawal, $tglakhir);

        $rows = [];

        $tot_ns_d  = 0; $tot_ns_k  = 0;
        $tot_ajp_d = 0; $tot_ajp_k = 0;
        $tot_nsd_d = 0; $tot_nsd_k = 0;
        $tot_lr_d  = 0; $tot_lr_k  = 0;
        $tot_nr_d  = 0; $tot_nr_k  = 0;

        foreach ($akuns as $akun) {
            $kode = (int) $akun['kode_akun3'];
            $kd1  = (int) $akun['kode_akun1'];
            $isDebNormal = ($kd1 == 1 || $kd1 == 5 || $kode === 3201);

            // 1. Neraca Saldo (NS)
            $tr_d = isset($sumTrans[$kode]) ? (float) $sumTrans[$kode]['debit'] : 0;
            $tr_k = isset($sumTrans[$kode]) ? (float) $sumTrans[$kode]['kredit'] : 0;

            $ns_d = 0; $ns_k = 0;
            if ($isDebNormal) {
                $saldo = $tr_d - $tr_k;
                if ($saldo >= 0) {
                    $ns_d = $saldo;
                } else {
                    $ns_k = abs($saldo);
                }
            } else {
                $saldo = $tr_k - $tr_d;
                if ($saldo >= 0) {
                    $ns_k = $saldo;
                } else {
                    $ns_d = abs($saldo);
                }
            }

            // 2. Ayat Jurnal Penyesuaian (AJP)
            $p_d = isset($sumAjp[$kode]) ? (float) $sumAjp[$kode]['debit'] : 0;
            $p_k = isset($sumAjp[$kode]) ? (float) $sumAjp[$kode]['kredit'] : 0;

            // Lewati akun jika tidak ada mutasi di transaksi maupun penyesuaian
            if ($ns_d == 0 && $ns_k == 0 && $p_d == 0 && $p_k == 0) {
                continue;
            }

            // 3. Neraca Saldo Disesuaikan (NSD)
            $net_nsd = ($ns_d - $ns_k) + ($p_d - $p_k);
            $nsd_d = 0; $nsd_k = 0;
            if ($net_nsd > 0) {
                $nsd_d = $net_nsd;
            } elseif ($net_nsd < 0) {
                $nsd_k = abs($net_nsd);
            }

            // 4. Laba Rugi (Pendapatan [Akun 4] & Beban [Akun 5])
            $lr_d = 0; $lr_k = 0;
            // 5. Neraca Akhir (Aktiva [Akun 1], Kewajiban [Akun 2], Modal [Akun 3])
            $nr_d = 0; $nr_k = 0;

            if ($kd1 == 4 || $kd1 == 5) {
                $lr_d = $nsd_d;
                $lr_k = $nsd_k;
            } else {
                $nr_d = $nsd_d;
                $nr_k = $nsd_k;
            }

            $rows[] = [
                'kode_akun3' => $kode,
                'nama_akun3' => $akun['nama_akun3'],
                'kode_akun1' => $kd1,
                'ns_d'       => $ns_d,
                'ns_k'       => $ns_k,
                'ajp_d'      => $p_d,
                'ajp_k'      => $p_k,
                'nsd_d'      => $nsd_d,
                'nsd_k'      => $nsd_k,
                'lr_d'       => $lr_d,
                'lr_k'       => $lr_k,
                'nr_d'       => $nr_d,
                'nr_k'       => $nr_k,
            ];

            $tot_ns_d  += $ns_d;  $tot_ns_k  += $ns_k;
            $tot_ajp_d += $p_d;   $tot_ajp_k += $p_k;
            $tot_nsd_d += $nsd_d; $tot_nsd_k += $nsd_k;
            $tot_lr_d  += $lr_d;  $tot_lr_k  += $lr_k;
            $tot_nr_d  += $nr_d;  $tot_nr_k  += $nr_k;
        }

        // Hitung Laba Bersih / Rugi Bersih
        $labaBersih = $tot_lr_k - $tot_lr_d; // Positif = Laba, Negatif = Rugi
        $isLaba = ($labaBersih >= 0);

        // Baris penyeimbang di Laba Rugi & Neraca
        $lr_penyeimbang_d = $isLaba ? $labaBersih : 0;
        $lr_penyeimbang_k = (!$isLaba) ? abs($labaBersih) : 0;

        $nr_penyeimbang_d = (!$isLaba) ? abs($labaBersih) : 0;
        $nr_penyeimbang_k = $isLaba ? $labaBersih : 0;

        $final_lr_d = $tot_lr_d + $lr_penyeimbang_d;
        $final_lr_k = $tot_lr_k + $lr_penyeimbang_k;

        $final_nr_d = $tot_nr_d + $nr_penyeimbang_d;
        $final_nr_k = $tot_nr_k + $nr_penyeimbang_k;

        return [
            'rows'       => $rows,
            'totals'     => [
                'ns_d'  => $tot_ns_d,  'ns_k'  => $tot_ns_k,
                'ajp_d' => $tot_ajp_d, 'ajp_k' => $tot_ajp_k,
                'nsd_d' => $tot_nsd_d, 'nsd_k' => $tot_nsd_k,
                'lr_d'  => $tot_lr_d,  'lr_k'  => $tot_lr_k,
                'nr_d'  => $tot_nr_d,  'nr_k'  => $tot_nr_k,
            ],
            'labaBersih' => $labaBersih,
            'isLaba'     => $isLaba,
            'penyeimbang' => [
                'lr_d' => $lr_penyeimbang_d,
                'lr_k' => $lr_penyeimbang_k,
                'nr_d' => $nr_penyeimbang_d,
                'nr_k' => $nr_penyeimbang_k,
            ],
            'finalTotals' => [
                'lr_d' => $final_lr_d,
                'lr_k' => $final_lr_k,
                'nr_d' => $final_nr_d,
                'nr_k' => $final_nr_k,
            ],
            'isBalance'  => (abs($final_lr_d - $final_lr_k) < 0.01) && (abs($final_nr_d - $final_nr_k) < 0.01),
        ];
    }
}
