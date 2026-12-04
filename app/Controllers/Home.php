<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();

        $totalAkun        = $db->table('akun3s')->countAllResults();
        $totalTransaksi   = $db->table('tbl_transaksi')->where('deleted_at', null)->countAllResults();
        $totalPenyesuaian = $db->table('tbl_penyesuaian')->where('deleted_at', null)->countAllResults();

        $sumRow = $db->table('tbl_nilai')
            ->selectSum('debit', 'total_debit')
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $totalMutasi = (float) ($sumRow->total_debit ?? 0);

        $recentTransaksi = $db->table('tbl_transaksi t')
            ->select('t.id_transaksi, t.kwitansi, t.tanggal, t.deskripsi, t.ketjurnal, COALESCE(SUM(n.debit), 0) AS nominal')
            ->join('tbl_nilai n', 'n.id_transaksi = t.id_transaksi AND n.deleted_at IS NULL', 'left')
            ->where('t.deleted_at', null)
            ->groupBy('t.id_transaksi')
            ->orderBy('t.tanggal', 'DESC')
            ->orderBy('t.id_transaksi', 'DESC')
            ->limit(6)
            ->get()
            ->getResult();

        return view('home', [
            'title'            => 'Ringkasan Akuntansi',
            'totalAkun'        => $totalAkun,
            'totalTransaksi'   => $totalTransaksi,
            'totalPenyesuaian' => $totalPenyesuaian,
            'totalMutasi'      => $totalMutasi,
            'recentTransaksi'  => $recentTransaksi,
        ]);
    }

    public function access_denied()
    {
        $data = [
            'title' => 'Access Denied',
        ];
        return view('errors/html/error_403_custom', $data);
    }
}
