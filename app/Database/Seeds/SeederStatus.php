<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederStatus extends Seeder
{
    public function run()
    {
        $statuses = [
            'Penerimaan',
            'Pengeluaran',
            'Investasi Masuk',
            'Investasi Keluar',
            'Normal',
        ];

        $tabel = $this->db->table('tbl_status');

        foreach ($statuses as $namaStatus) {
            if ($tabel->where('status', $namaStatus)->countAllResults() > 0) {
                continue;
            }

            $tabel->insert([
                'status' => $namaStatus,
            ]);
        }
    }
}
