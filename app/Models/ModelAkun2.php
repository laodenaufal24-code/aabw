<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAkun2 extends Model
{
    protected $table         = 'akun2s';
    protected $primaryKey    = 'id_akun2';
    protected $returnType    = 'object';
    protected $allowedFields = ['kode_akun1', 'kode_akun2', 'nama_akun2'];

    public function ambilrelasi()
    {
        return $this->db->table('akun2s')
            ->select('akun2s.*, akun1s.nama_akun1')
            ->join('akun1s', 'akun1s.kode_akun1 = akun2s.kode_akun1')
            ->get()
            ->getResult();
    }
}
