<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAkun3 extends Model
{
    protected $table         = 'akun3s';
    protected $primaryKey    = 'id_akun3';
    protected $returnType    = 'object';
    protected $allowedFields = ['kode_akun1', 'kode_akun2', 'kode_akun3', 'nama_akun3'];

    public function ambilrelasi()
    {
        return $this->db->table('akun3s')
            ->select('akun3s.*, akun2s.kode_akun2 AS kode_induk2, akun2s.nama_akun2, akun1s.kode_akun1 AS kode_induk1, akun1s.nama_akun1')
            ->join('akun2s', 'akun2s.id_akun2 = akun3s.kode_akun2')
            ->join('akun1s', 'akun1s.id_akun1 = akun3s.kode_akun1')
            ->get()
            ->getResult();
    }
}
