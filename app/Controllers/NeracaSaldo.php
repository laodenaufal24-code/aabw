<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;

class NeracaSaldo extends BaseController
{
    protected $objTransaksi;

    public function __construct()
    {
        $this->objTransaksi = new ModelTransaksi();
    }

    /**
     * Tampilan utama Neraca Saldo
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $minTgl = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $maxTgl = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');

        $tglawal  = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir = $this->request->getVar('tglakhir') ?: $maxTgl;

        $dataNeracaSaldo = $this->generateNeracaSaldo($tglawal, $tglakhir);

        $data = [
            'title'           => 'Neraca Saldo',
            'tglawal'         => $tglawal,
            'tglakhir'        => $tglakhir,
            'dataNeracaSaldo' => $dataNeracaSaldo,
        ];

        return view('neracasaldo/index', $data);
    }

    /**
     * Cetak Neraca Saldo (PDF / Print View)
     */
    public function cetaknspdf()
    {
        $db = \Config\Database::connect();
        $minTgl = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $maxTgl = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');

        $tglawal  = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir = $this->request->getVar('tglakhir') ?: $maxTgl;

        $dataNeracaSaldo = $this->generateNeracaSaldo($tglawal, $tglakhir);

        $data = [
            'title'           => 'Laporan Neraca Saldo',
            'tglawal'         => $tglawal,
            'tglakhir'        => $tglakhir,
            'dataNeracaSaldo' => $dataNeracaSaldo,
        ];

        return view('neracasaldo/cetaknspdf', $data);
    }

    /**
     * Hitung Neraca Saldo dari mutasi transaksi
     */
    private function generateNeracaSaldo($tglawal, $tglakhir)
    {
        $akuns = $this->objTransaksi->ambil_akun3();
        $sumTrans = $this->objTransaksi->get_sum_transaksi_per_akun($tglawal, $tglakhir);

        $rows = [];
        $totalDebit = 0;
        $totalKredit = 0;

        foreach ($akuns as $akun) {
            $kode = (int) $akun['kode_akun3'];
            $kd1  = (int) $akun['kode_akun1'];

            // Akun 1 (Aktiva), 5 (Beban), dan Prive (3201) bersaldo normal Debit
            $isDebitNormal = in_array($kd1, [1, 5]) || $kode === 3201;

            $d = isset($sumTrans[$kode]) ? (float) $sumTrans[$kode]['debit'] : 0;
            $k = isset($sumTrans[$kode]) ? (float) $sumTrans[$kode]['kredit'] : 0;

            if ($d == 0 && $k == 0) {
                continue; // Lewati akun tanpa mutasi
            }

            $saldoDebit = 0;
            $saldoKredit = 0;

            if ($isDebitNormal) {
                $saldo = $d - $k;
                if ($saldo >= 0) {
                    $saldoDebit = $saldo;
                } else {
                    $saldoKredit = abs($saldo);
                }
            } else {
                $saldo = $k - $d;
                if ($saldo >= 0) {
                    $saldoKredit = $saldo;
                } else {
                    $saldoDebit = abs($saldo);
                }
            }

            $rows[] = [
                'kode_akun3'  => $kode,
                'nama_akun3'  => $akun['nama_akun3'],
                'kode_akun1'  => $kd1,
                'debit'       => $saldoDebit,
                'kredit'      => $saldoKredit,
            ];

            $totalDebit += $saldoDebit;
            $totalKredit += $saldoKredit;
        }

        return [
            'rows'        => $rows,
            'totalDebit'  => $totalDebit,
            'totalKredit' => $totalKredit,
            'isBalance'   => abs($totalDebit - $totalKredit) < 0.01,
        ];
    }
}
