<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelNilai extends Model
{
    protected $table            = 'tbl_nilai';
    protected $primaryKey       = 'id_nilai';
    protected $returnType       = 'object';
    protected $allowedFields    = ['id_transaksi', 'kode_akun3', 'debit', 'kredit', 'id_status'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function ambilrelasiid($id)
    {
        return $this->db->table('tbl_nilai')
            ->select('tbl_nilai.*, akun3s.nama_akun3, tbl_status.status')
            ->join('akun3s', 'akun3s.kode_akun3 = tbl_nilai.kode_akun3', 'left')
            ->join('tbl_status', 'tbl_status.id_status = tbl_nilai.id_status', 'left')
            ->where('tbl_nilai.id_transaksi', $id)
            ->orderBy('tbl_nilai.id_nilai', 'ASC')
            ->get()
            ->getResultObject();
    }
}
