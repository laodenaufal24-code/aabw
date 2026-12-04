<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;

class Laporan extends BaseController
{
    protected $objTransaksi;

    public function __construct()
    {
        $this->objTransaksi = new ModelTransaksi();
    }

    /**
     * Helper untuk menentukan rentang tanggal awal & akhir
     */
    private function getFilterTanggal()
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

        return [$tglawal, $tglakhir];
    }

    /**
     * Helper kalkulasi saldo komprehensif setelah penyesuaian (NSD)
     */
    private function getSaldoAkunLaporan($tglawal, $tglakhir)
    {
        $akuns    = $this->objTransaksi->ambil_akun3();
        $sumTrans = $this->objTransaksi->get_sum_transaksi_per_akun($tglawal, $tglakhir);
        $sumAjp   = $this->objTransaksi->get_sum_penyesuaian_per_akun($tglawal, $tglakhir);

        $pendapatan = [];
        $beban      = [];
        $aktivaLancar = [];
        $aktivaTetap  = [];
        $kewajiban    = [];
        $modalAwal    = 0;
        $prive        = 0;

        $totPendapatan = 0;
        $totBeban      = 0;

        foreach ($akuns as $akun) {
            $kode = (int) $akun['kode_akun3'];
            $kd1  = (int) $akun['kode_akun1'];
            $isDebNormal = ($kd1 == 1 || $kd1 == 5 || $kode === 3201);

            $tr_d = isset($sumTrans[$kode]) ? (float) $sumTrans[$kode]['debit'] : 0;
            $tr_k = isset($sumTrans[$kode]) ? (float) $sumTrans[$kode]['kredit'] : 0;

            $ns_d = 0; $ns_k = 0;
            if ($isDebNormal) {
                $saldo = $tr_d - $tr_k;
                if ($saldo >= 0) $ns_d = $saldo; else $ns_k = abs($saldo);
            } else {
                $saldo = $tr_k - $tr_d;
                if ($saldo >= 0) $ns_k = $saldo; else $ns_d = abs($saldo);
            }

            $p_d = isset($sumAjp[$kode]) ? (float) $sumAjp[$kode]['debit'] : 0;
            $p_k = isset($sumAjp[$kode]) ? (float) $sumAjp[$kode]['kredit'] : 0;

            $net_nsd = ($ns_d - $ns_k) + ($p_d - $p_k);
            $nsd_d = 0; $nsd_k = 0;
            if ($net_nsd > 0) $nsd_d = $net_nsd;
            elseif ($net_nsd < 0) $nsd_k = abs($net_nsd);

            // Pendapatan (Akun 4)
            if ($kd1 == 4) {
                $saldo = $nsd_k - $nsd_d;
                if ($saldo != 0) {
                    $pendapatan[] = ['kode' => $kode, 'nama' => $akun['nama_akun3'], 'saldo' => $saldo];
                    $totPendapatan += $saldo;
                }
            }

            // Beban (Akun 5)
            if ($kd1 == 5) {
                $saldo = $nsd_d - $nsd_k;
                if ($saldo != 0) {
                    $beban[] = ['kode' => $kode, 'nama' => $akun['nama_akun3'], 'saldo' => $saldo];
                    $totBeban += $saldo;
                }
            }

            // Aktiva (Akun 1)
            if ($kd1 == 1) {
                if (substr((string) $kode, 0, 2) === '11') {
                    $saldo = $nsd_d - $nsd_k;
                    if ($saldo != 0) {
                        $aktivaLancar[] = ['kode' => $kode, 'nama' => $akun['nama_akun3'], 'saldo' => $saldo];
                    }
                } else {
                    if ($kode === 1202) {
                        // Kontra Akun: Akumulasi Penyusutan (Saldo Kredit mengurangi Aset Tetap)
                        $saldo = -($nsd_k - $nsd_d);
                        $aktivaTetap[] = ['kode' => $kode, 'nama' => $akun['nama_akun3'], 'saldo' => $saldo, 'is_kontra' => true];
                    } else {
                        $saldo = $nsd_d - $nsd_k;
                        if ($saldo != 0) {
                            $aktivaTetap[] = ['kode' => $kode, 'nama' => $akun['nama_akun3'], 'saldo' => $saldo, 'is_kontra' => false];
                        }
                    }
                }
            }

            // Kewajiban (Akun 2)
            if ($kd1 == 2) {
                $saldo = $nsd_k - $nsd_d;
                if ($saldo != 0) {
                    $kewajiban[] = ['kode' => $kode, 'nama' => $akun['nama_akun3'], 'saldo' => $saldo];
                }
            }

            // Modal Pemilik (Akun 3101) & Prive (Akun 3201)
            if ($kode === 3101) {
                $modalAwal = $nsd_k - $nsd_d;
            }
            if ($kode === 3201) {
                $prive = $nsd_d - $nsd_k;
            }
        }

        $labaBersih = $totPendapatan - $totBeban;
        $isLaba     = ($labaBersih >= 0);
        $modalAkhir = $modalAwal + $labaBersih - $prive;

        $totAktivaLancar = array_sum(array_column($aktivaLancar, 'saldo'));
        $totAktivaTetap  = array_sum(array_column($aktivaTetap, 'saldo'));
        $totAktiva       = $totAktivaLancar + $totAktivaTetap;

        $totKewajiban    = array_sum(array_column($kewajiban, 'saldo'));
        $totPasiva       = $totKewajiban + $modalAkhir;
        $isBalance       = (abs($totAktiva - $totPasiva) < 0.01);

        return [
            'pendapatan'      => $pendapatan,
            'totPendapatan'   => $totPendapatan,
            'beban'           => $beban,
            'totBeban'        => $totBeban,
            'labaBersih'      => $labaBersih,
            'isLaba'          => $isLaba,
            'modalAwal'       => $modalAwal,
            'prive'           => $prive,
            'modalAkhir'      => $modalAkhir,
            'aktivaLancar'    => $aktivaLancar,
            'totAktivaLancar' => $totAktivaLancar,
            'aktivaTetap'     => $aktivaTetap,
            'totAktivaTetap'  => $totAktivaTetap,
            'totAktiva'       => $totAktiva,
            'kewajiban'       => $kewajiban,
            'totKewajiban'    => $totKewajiban,
            'totPasiva'       => $totPasiva,
            'isBalance'       => $isBalance,
        ];
    }

    /**
     * Helper kalkulasi data Arus Kas (Metode Langsung & Klasifikasi Aktivitas)
     */
    private function getDataArusKas($tglawal, $tglakhir)
    {
        $db = \Config\Database::connect();

        // 1. Saldo Awal Kas sebelum tglawal
        $qAwal = $db->table('tbl_transaksi')
            ->select('SUM(tbl_nilai.debit) as deb, SUM(tbl_nilai.kredit) as kre')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->where('tbl_nilai.kode_akun3', 1101)
            ->where('tbl_transaksi.tanggal <', $tglawal)
            ->get()->getRowArray();

        $saldoAwalKas = (float)($qAwal['deb'] ?? 0) - (float)($qAwal['kre'] ?? 0);

        // 2. Daftar Penerimaan Kas (Debit Kas)
        $penerimaan = $db->table('tbl_transaksi')
            ->select('tbl_transaksi.id_transaksi, tbl_transaksi.tanggal, tbl_transaksi.ketjurnal, tbl_transaksi.deskripsi, tbl_nilai.debit as nominal')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->where('tbl_nilai.kode_akun3', 1101)
            ->where('tbl_nilai.debit >', 0)
            ->where('tbl_transaksi.tanggal >=', $tglawal)
            ->where('tbl_transaksi.tanggal <=', $tglakhir)
            ->orderBy('tbl_transaksi.tanggal', 'ASC')
            ->orderBy('tbl_transaksi.id_transaksi', 'ASC')
            ->get()->getResultArray();

        $totPenerimaan = 0;
        foreach ($penerimaan as $p) {
            $totPenerimaan += (float)$p['nominal'];
        }

        // 3. Daftar Pengeluaran Kas (Kredit Kas)
        $pengeluaran = $db->table('tbl_transaksi')
            ->select('tbl_transaksi.id_transaksi, tbl_transaksi.tanggal, tbl_transaksi.ketjurnal, tbl_transaksi.deskripsi, tbl_nilai.kredit as nominal')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->where('tbl_nilai.kode_akun3', 1101)
            ->where('tbl_nilai.kredit >', 0)
            ->where('tbl_transaksi.tanggal >=', $tglawal)
            ->where('tbl_transaksi.tanggal <=', $tglakhir)
            ->orderBy('tbl_transaksi.tanggal', 'ASC')
            ->orderBy('tbl_transaksi.id_transaksi', 'ASC')
            ->get()->getResultArray();

        $totPengeluaran = 0;
        foreach ($pengeluaran as $k) {
            $totPengeluaran += (float)$k['nominal'];
        }

        // 4. Klasifikasi Berdasarkan Aktivitas (Operasi, Investasi, Pendanaan)
        $transKas = $db->table('tbl_transaksi')
            ->select('DISTINCT(tbl_transaksi.id_transaksi)')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->where('tbl_nilai.kode_akun3', 1101)
            ->where('tbl_transaksi.tanggal >=', $tglawal)
            ->where('tbl_transaksi.tanggal <=', $tglakhir)
            ->orderBy('tbl_transaksi.tanggal', 'ASC')
            ->orderBy('tbl_transaksi.id_transaksi', 'ASC')
            ->get()->getResultArray();

        $operasional = [];
        $investasi   = [];
        $pendanaan   = [];

        $totOp  = 0;
        $totInv = 0;
        $totPen = 0;

        foreach ($transKas as $tk) {
            $id = $tk['id_transaksi'];
            $details = $db->table('tbl_transaksi')
                ->select('tbl_transaksi.id_transaksi, tbl_transaksi.tanggal, tbl_transaksi.deskripsi, tbl_transaksi.ketjurnal, tbl_nilai.kode_akun3, tbl_nilai.debit, tbl_nilai.kredit, akun3s.nama_akun3, akun3s.kode_akun1')
                ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
                ->join('akun3s', 'tbl_nilai.kode_akun3 = akun3s.kode_akun3')
                ->where('tbl_transaksi.id_transaksi', $id)
                ->get()->getResultArray();

            $kasDeb = 0; $kasKre = 0;
            $contraLines = [];
            $tgl = ''; $ket = '';

            foreach ($details as $d) {
                $tgl = $d['tanggal'];
                $ket = !empty($d['ketjurnal']) ? $d['ketjurnal'] : $d['deskripsi'];
                if ($d['kode_akun3'] == 1101) {
                    $kasDeb += (float)$d['debit'];
                    $kasKre += (float)$d['kredit'];
                } else {
                    $contraLines[] = $d;
                }
            }

            $netKas = $kasDeb - $kasKre;

            if (count($contraLines) === 1) {
                $contra = $contraLines[0];
                $kd1 = (int)$contra['kode_akun1'];
                $kd3 = (int)$contra['kode_akun3'];

                $rowItem = [
                    'tanggal'    => $tgl,
                    'keterangan' => $ket,
                    'akun_lawan' => $contra['nama_akun3'],
                    'masuk'      => $netKas > 0 ? $netKas : 0,
                    'keluar'     => $netKas < 0 ? abs($netKas) : 0,
                    'net'        => $netKas,
                ];

                if ($kd1 == 3 || substr((string)$kd3, 0, 2) === '22') {
                    $pendanaan[] = $rowItem;
                    $totPen += $netKas;
                } elseif (substr((string)$kd3, 0, 2) === '12') {
                    $investasi[] = $rowItem;
                    $totInv += $netKas;
                } else {
                    $operasional[] = $rowItem;
                    $totOp += $netKas;
                }
            } else {
                // Compound entry (misal Penyetoran Modal dengan perlengkapan dan peralatan)
                $hasModal = false;
                foreach ($contraLines as $c) {
                    if ($c['kode_akun1'] == 3) $hasModal = true;
                }

                $rowItem = [
                    'tanggal'    => $tgl,
                    'keterangan' => $ket,
                    'akun_lawan' => $hasModal ? 'Modal Pemilik' : 'Campuran',
                    'masuk'      => $netKas > 0 ? $netKas : 0,
                    'keluar'     => $netKas < 0 ? abs($netKas) : 0,
                    'net'        => $netKas,
                ];

                if ($hasModal) {
                    $pendanaan[] = $rowItem;
                    $totPen += $netKas;
                } else {
                    $operasional[] = $rowItem;
                    $totOp += $netKas;
                }
            }
        }

        $kenaikanKas = $totPenerimaan - $totPengeluaran;
        $saldoAkhirKas = $saldoAwalKas + $kenaikanKas;

        return [
            'saldoAwalKas'   => $saldoAwalKas,
            'penerimaan'     => $penerimaan,
            'totPenerimaan'  => $totPenerimaan,
            'pengeluaran'    => $pengeluaran,
            'totPengeluaran' => $totPengeluaran,
            'operasional'    => $operasional,
            'totOperasional' => $totOp,
            'investasi'      => $investasi,
            'totInvestasi'   => $totInv,
            'pendanaan'      => $pendanaan,
            'totPendanaan'   => $totPen,
            'kenaikanKas'    => $kenaikanKas,
            'saldoAkhirKas'  => $saldoAkhirKas,
        ];
    }

    // ==========================================
    // 1. LAPORAN NERACA (Video #17)
    // ==========================================
    public function neraca()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $laporan = $this->getSaldoAkunLaporan($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Neraca',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'laporan'  => $laporan,
        ];

        return view('laporan/neraca', $data);
    }

    public function cetakneracapdf()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $laporan = $this->getSaldoAkunLaporan($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Neraca (Balance Sheet)',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'laporan'  => $laporan,
        ];

        return view('laporan/cetakneracapdf', $data);
    }

    // ==========================================
    // 2. LAPORAN LABA RUGI (Video #17)
    // ==========================================
    public function labarugi()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $laporan = $this->getSaldoAkunLaporan($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Laba Rugi',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'laporan'  => $laporan,
        ];

        return view('laporan/labarugi', $data);
    }

    public function cetaklabarugipdf()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $laporan = $this->getSaldoAkunLaporan($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Laba Rugi (Income Statement)',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'laporan'  => $laporan,
        ];

        return view('laporan/cetaklabarugipdf', $data);
    }

    // ==========================================
    // 3. LAPORAN PERUBAHAN MODAL (Video #17)
    // ==========================================
    public function perubahanmodal()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $laporan = $this->getSaldoAkunLaporan($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Perubahan Modal',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'laporan'  => $laporan,
        ];

        return view('laporan/perubahanmodal', $data);
    }

    public function cetakperubahanmodalpdf()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $laporan = $this->getSaldoAkunLaporan($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Perubahan Modal (Equity Statement)',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'laporan'  => $laporan,
        ];

        return view('laporan/cetakperubahanmodalpdf', $data);
    }

    // ==========================================
    // 4. LAPORAN ARUS KAS (Video #17 - Part Arus Kas)
    // ==========================================
    public function aruskas()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $aruskas = $this->getDataArusKas($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Arus Kas',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'aruskas'  => $aruskas,
        ];

        return view('laporan/aruskas', $data);
    }

    public function cetakaruskaspdf()
    {
        [$tglawal, $tglakhir] = $this->getFilterTanggal();
        $aruskas = $this->getDataArusKas($tglawal, $tglakhir);

        $data = [
            'title'    => 'Laporan Arus Kas (Cash Flow Statement)',
            'tglawal'  => $tglawal,
            'tglakhir' => $tglakhir,
            'aruskas'  => $aruskas,
        ];

        return view('laporan/cetakaruskaspdf', $data);
    }
}
