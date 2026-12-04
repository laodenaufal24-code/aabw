<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelNilaiPenyesuaian extends Model
{
    protected $table         = 'tbl_nilaipenyesuaian';
    protected $primaryKey    = 'id_nilaipenyesuaian';
    protected $returnType    = 'object';
    protected $allowedFields = ['id_penyesuaian', 'kode_akun3', 'debit', 'kredit', 'id_status'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function ambilrelasiid($id)
    {
        return $this->db->table('tbl_nilaipenyesuaian')
            ->select('tbl_nilaipenyesuaian.*, akun3s.nama_akun3, tbl_status.status')
            ->join('akun3s', 'akun3s.kode_akun3 = tbl_nilaipenyesuaian.kode_akun3', 'left')
            ->join('tbl_status', 'tbl_status.id_status = tbl_nilaipenyesuaian.id_status', 'left')
            ->where('tbl_nilaipenyesuaian.id_penyesuaian', $id)
            ->orderBy('tbl_nilaipenyesuaian.id_nilaipenyesuaian', 'ASC')
            ->get()
            ->getResultObject();
    }
}
