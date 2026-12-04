<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;

class JurnalUmum extends BaseController
{
    protected $objTransaksi;

    public function __construct()
    {
        $this->objTransaksi = new ModelTransaksi();
    }

    /**
     * Tampilan utama Jurnal Umum dengan filter rentang tanggal
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $minTgl = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $maxTgl = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');

        $tglawal  = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir = $this->request->getVar('tglakhir') ?: $maxTgl;

        $dataJurnal = $this->objTransaksi->get_jurnalumum($tglawal, $tglakhir);

        $data = [
            'title'      => 'Jurnal Umum',
            'tglawal'    => $tglawal,
            'tglakhir'   => $tglakhir,
            'dataJurnal' => $dataJurnal,
        ];

        return view('jurnalumum/index', $data);
    }

    /**
     * Cetak Laporan Jurnal Umum (Print / PDF)
     */
    public function cetakjupdf()
    {
        $db = \Config\Database::connect();
        $minTgl = $db->table('tbl_transaksi')->selectMin('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-01');
        $maxTgl = $db->table('tbl_transaksi')->selectMax('tanggal')->get()->getRowArray()['tanggal'] ?? date('Y-m-t');

        $tglawal  = $this->request->getVar('tglawal') ?: $minTgl;
        $tglakhir = $this->request->getVar('tglakhir') ?: $maxTgl;

        $dataJurnal = $this->objTransaksi->get_jurnalumum($tglawal, $tglakhir);

        $data = [
            'title'      => 'Laporan Jurnal Umum',
            'tglawal'    => $tglawal,
            'tglakhir'   => $tglakhir,
            'dataJurnal' => $dataJurnal,
        ];

        return view('jurnalumum/cetakjupdf', $data);
    }
}
