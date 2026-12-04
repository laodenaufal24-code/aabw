<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;

class Posting extends BaseController
{
    protected $objTransaksi;

    public function __construct()
    {
        $this->objTransaksi = new ModelTransaksi();
    }

    /**
     * Halaman Posting / Buku Besar
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $minTgl = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $maxTgl = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');

        $tglawal    = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir   = $this->request->getVar('tglakhir') ?: $maxTgl;
        $kode_akun3 = $this->request->getVar('kode_akun3');

        $dtakun3   = $this->objTransaksi->ambil_akun3();
        $bukuBesar = $this->generateBukuBesar($tglawal, $tglakhir, $kode_akun3);

        $data = [
            'title'       => 'Posting (Buku Besar)',
            'tglawal'     => $tglawal,
            'tglakhir'    => $tglakhir,
            'kode_akun3'  => $kode_akun3,
            'dtakun3'     => $dtakun3,
            'bukuBesar'   => $bukuBesar,
        ];

        return view('posting/index', $data);
    }

    /**
     * Cetak Laporan Posting (Print / PDF)
     */
    public function postingpdf()
    {
        $db = \Config\Database::connect();
        $minTgl = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $maxTgl = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');

        $tglawal    = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir   = $this->request->getVar('tglakhir') ?: $maxTgl;
        $kode_akun3 = $this->request->getVar('kode_akun3');

        $dtakun3   = $this->objTransaksi->ambil_akun3();
        $bukuBesar = $this->generateBukuBesar($tglawal, $tglakhir, $kode_akun3);

        $data = [
            'title'      => 'Laporan Posting (Buku Besar)',
            'tglawal'    => $tglawal,
            'tglakhir'   => $tglakhir,
            'kode_akun3' => $kode_akun3,
            'dtakun3'    => $dtakun3,
            'bukuBesar'  => $bukuBesar,
        ];

        return view('posting/postingpdf', $data);
    }

    /**
     * Mengolah mutasi transaksi menjadi format Buku Besar per akun
     */
    private function generateBukuBesar($tglawal, $tglakhir, $kode_akun3 = null)
    {
        $dtakun3 = $this->objTransaksi->ambil_akun3();
        $result = [];

        foreach ($dtakun3 as $akun) {
            $kode = (int) $akun['kode_akun3'];
            if (!empty($kode_akun3) && $kode !== (int) $kode_akun3) {
                continue;
            }

            // Ambil mutasi transaksi periode ini
            $mutasi = $this->objTransaksi->get_posting($tglawal, $tglakhir, $kode);
            // Ambil saldo sebelum tglawal (Saldo Awal)
            $saldoAwalRaw = $this->objTransaksi->get_saldo_awal($tglawal, $kode);

            // Akun 1 (Aktiva) & 5 (Beban) serta Prive (3201) bersaldo normal Debit
            $isDebitNormal = in_array((int) $akun['kode_akun1'], [1, 5]) || $kode === 3201;

            $saldoAwalNominal = $isDebitNormal
                ? ($saldoAwalRaw['debit'] - $saldoAwalRaw['kredit'])
                : ($saldoAwalRaw['kredit'] - $saldoAwalRaw['debit']);

            // Jika tidak memilih akun spesifik dan tidak ada mutasi & saldo nol, lewati akun kosong
            if (empty($kode_akun3) && empty($mutasi) && abs($saldoAwalNominal) < 0.01) {
                continue;
            }

            $barisMutasi = [];
            $runningSaldo = $saldoAwalNominal;

            foreach ($mutasi as $m) {
                $deb = (float) $m['debit'];
                $kre = (float) $m['kredit'];

                if ($isDebitNormal) {
                    $runningSaldo += ($deb - $kre);
                } else {
                    $runningSaldo += ($kre - $deb);
                }

                $barisMutasi[] = [
                    'tanggal'      => $m['tanggal'],
                    'deskripsi'    => $m['deskripsi'],
                    'ketjurnal'    => $m['ketjurnal'],
                    'ref'          => 'JU-' . ltrim($m['kwitansi'], '0'),
                    'debit'        => $deb,
                    'kredit'       => $kre,
                    'saldo_debit'  => $isDebitNormal ? $runningSaldo : ($runningSaldo < 0 ? abs($runningSaldo) : 0),
                    'saldo_kredit' => (! $isDebitNormal) ? $runningSaldo : ($runningSaldo < 0 ? abs($runningSaldo) : 0),
                ];
            }

            $result[] = [
                'kode_akun3'    => $kode,
                'nama_akun3'    => $akun['nama_akun3'],
                'kode_akun1'    => $akun['kode_akun1'],
                'isDebitNormal' => $isDebitNormal,
                'saldoAwal'     => [
                    'nominal' => $saldoAwalNominal,
                    'debit'   => $isDebitNormal ? max(0, $saldoAwalNominal) : ($saldoAwalNominal < 0 ? abs($saldoAwalNominal) : 0),
                    'kredit'  => (! $isDebitNormal) ? max(0, $saldoAwalNominal) : ($saldoAwalNominal < 0 ? abs($saldoAwalNominal) : 0),
                ],
                'mutasi'        => $barisMutasi,
                'saldoAkhir'    => $runningSaldo,
            ];
        }

        return $result;
    }
}
