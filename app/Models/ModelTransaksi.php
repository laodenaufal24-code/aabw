<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelTransaksi extends Model
{
    protected $table            = 'tbl_transaksi';
    protected $primaryKey       = 'id_transaksi';
    protected $returnType       = 'object';
    protected $allowedFields    = ['kwitansi', 'tanggal', 'deskripsi', 'ketjurnal'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function noKwitansi(): string
    {
        $number = $this->db->table('tbl_transaksi')
            ->select('RIGHT(tbl_transaksi.kwitansi, 4) AS kwitansi', false)
            ->orderBy('kwitansi', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $no = ($number === null) ? 1 : ((int) $number['kwitansi'] + 1);
        return str_pad((string) $no, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Query data Jurnal Umum dengan filter rentang tanggal
     */
    public function get_jurnalumum($tglawal = null, $tglakhir = null)
    {
        $builder = $this->db->table('tbl_transaksi')
            ->select('tbl_transaksi.id_transaksi, tbl_transaksi.kwitansi, tbl_transaksi.tanggal, tbl_transaksi.deskripsi, tbl_transaksi.ketjurnal, tbl_nilai.id_nilai, tbl_nilai.kode_akun3, tbl_nilai.debit, tbl_nilai.kredit, tbl_nilai.id_status, akun3s.nama_akun3, akun3s.kode_akun1')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->join('akun3s', 'tbl_nilai.kode_akun3 = akun3s.kode_akun3', 'left')
            ->orderBy('tbl_transaksi.tanggal', 'ASC')
            ->orderBy('tbl_transaksi.kwitansi', 'ASC')
            ->orderBy('tbl_transaksi.id_transaksi', 'ASC')
            ->orderBy('tbl_nilai.debit', 'DESC')
            ->orderBy('tbl_nilai.id_nilai', 'ASC');

        if (!empty($tglawal) && !empty($tglakhir)) {
            $builder->where('tbl_transaksi.tanggal >=', $tglawal)
                    ->where('tbl_transaksi.tanggal <=', $tglakhir);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Query data Posting / Buku Besar untuk akun tertentu atau semua akun
     */
    public function get_posting($tglawal = null, $tglakhir = null, $kode_akun3 = null)
    {
        $builder = $this->db->table('tbl_transaksi')
            ->select('tbl_transaksi.id_transaksi, tbl_transaksi.kwitansi, tbl_transaksi.tanggal, tbl_transaksi.deskripsi, tbl_transaksi.ketjurnal, tbl_nilai.id_nilai, tbl_nilai.kode_akun3, tbl_nilai.debit, tbl_nilai.kredit, tbl_nilai.id_status, akun3s.nama_akun3, akun3s.kode_akun1')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->join('akun3s', 'tbl_nilai.kode_akun3 = akun3s.kode_akun3', 'left')
            ->orderBy('tbl_transaksi.tanggal', 'ASC')
            ->orderBy('tbl_transaksi.kwitansi', 'ASC')
            ->orderBy('tbl_transaksi.id_transaksi', 'ASC')
            ->orderBy('tbl_nilai.id_nilai', 'ASC');

        if (!empty($kode_akun3)) {
            $builder->where('tbl_nilai.kode_akun3', $kode_akun3);
        }

        if (!empty($tglawal) && !empty($tglakhir)) {
            $builder->where('tbl_transaksi.tanggal >=', $tglawal)
                    ->where('tbl_transaksi.tanggal <=', $tglakhir);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Menghitung total debit dan kredit sebelum tglawal untuk akun tertentu (Saldo Awal)
     */
    public function get_saldo_awal($tglawal, $kode_akun3)
    {
        $builder = $this->db->table('tbl_transaksi')
            ->select('SUM(tbl_nilai.debit) as tot_debit, SUM(tbl_nilai.kredit) as tot_kredit')
            ->join('tbl_nilai', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi')
            ->where('tbl_nilai.kode_akun3', $kode_akun3)
            ->where('tbl_transaksi.tanggal <', $tglawal);

        $row = $builder->get()->getRowArray();
        return [
            'debit'  => (float) ($row['tot_debit'] ?? 0),
            'kredit' => (float) ($row['tot_kredit'] ?? 0),
        ];
    }

    /**
     * Mengambil daftar master akun3 untuk dropdown posting
     */
    public function ambil_akun3()
    {
        return $this->db->table('akun3s')
            ->orderBy('kode_akun3', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengambil detail satu akun3 berdasarkan kode
     */
    public function ambil_akun3_by_kode($kode_akun3)
    {
        return $this->db->table('akun3s')
            ->where('kode_akun3', $kode_akun3)
            ->get()
            ->getRowArray();
    }

    /**
     * Mengambil ringkasan mutasi debit/kredit per akun3 dari tbl_nilai (Transaksi)
     */
    public function get_sum_transaksi_per_akun($tglawal = null, $tglakhir = null)
    {
        $builder = $this->db->table('tbl_nilai')
            ->select('tbl_nilai.kode_akun3, SUM(tbl_nilai.debit) as tot_debit, SUM(tbl_nilai.kredit) as tot_kredit')
            ->join('tbl_transaksi', 'tbl_transaksi.id_transaksi = tbl_nilai.id_transaksi');

        if (!empty($tglawal) && !empty($tglakhir)) {
            $builder->where('tbl_transaksi.tanggal >=', $tglawal)
                    ->where('tbl_transaksi.tanggal <=', $tglakhir);
        }

        $res = $builder->groupBy('tbl_nilai.kode_akun3')->get()->getResultArray();
        $map = [];
        foreach ($res as $r) {
            $map[$r['kode_akun3']] = [
                'debit'  => (float) $r['tot_debit'],
                'kredit' => (float) $r['tot_kredit'],
            ];
        }
        return $map;
    }

    /**
     * Mengambil ringkasan mutasi debit/kredit per akun3 dari tbl_nilaipenyesuaian (AJP)
     */
    public function get_sum_penyesuaian_per_akun($tglawal = null, $tglakhir = null)
    {
        $builder = $this->db->table('tbl_nilaipenyesuaian')
            ->select('tbl_nilaipenyesuaian.kode_akun3, SUM(tbl_nilaipenyesuaian.debit) as tot_debit, SUM(tbl_nilaipenyesuaian.kredit) as tot_kredit')
            ->join('tbl_penyesuaian', 'tbl_penyesuaian.id_penyesuaian = tbl_nilaipenyesuaian.id_penyesuaian');

        if (!empty($tglawal) && !empty($tglakhir)) {
            $builder->where('tbl_penyesuaian.tanggal >=', $tglawal)
                    ->where('tbl_penyesuaian.tanggal <=', $tglakhir);
        }

        $res = $builder->groupBy('tbl_nilaipenyesuaian.kode_akun3')->get()->getResultArray();
        $map = [];
        foreach ($res as $r) {
            $map[$r['kode_akun3']] = [
                'debit'  => (float) $r['tot_debit'],
                'kredit' => (float) $r['tot_kredit'],
            ];
        }
        return $map;
    }
}
