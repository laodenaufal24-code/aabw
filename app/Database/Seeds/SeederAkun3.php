<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederAkun3 extends Seeder
{
    public function run()
    {
        // [nama akun 2, kode akun 3, nama akun 3]
        $data = [
            ['Aktiva Lancar',            1101, 'Kas'],
            ['Aktiva Lancar',            1102, 'Piutang Usaha'],
            ['Aktiva Lancar',            1103, 'Sewa Dibayar dimuka'],
            ['Aktiva Lancar',            1104, 'Asuransi Dibayar dimuka'],
            ['Aktiva Lancar',            1105, 'Perlengkapan Kantor'],
            ['Aktiva Tetap',             1201, 'Peralatan Kantor'],
            ['Aktiva Tetap',             1202, 'Akumulasi Penyusutan P. Kantor'],
            ['Utang Jangka Pendek',      2101, 'Utang Usaha'],
            ['Utang Jangka Pendek',      2102, 'Utang Gaji'],
            ['Utang Jangka Panjang',     2201, 'Utang Bank'],
            ['Modal Pemilik',            3101, 'Modal Pemilik'],
            ['Prive Pemilik',            3201, 'Prive Pemilik'],
            ['Pendapatan Usaha',         4101, 'Pendapatan Jasa'],
            ['Pendapatan di Luar Usaha', 4201, 'Pendapatan Bunga'],
            ['Beban Usaha',              5101, 'Beban Gaji'],
            ['Beban Usaha',              5102, 'Beban Sewa'],
            ['Beban Usaha',              5103, 'Beban Perlengkapan Kantor'],
            ['Beban Usaha',              5104, 'Beban Penyusutan P. Kantor'],
            ['Beban Usaha',              5105, 'Beban Asuransi'],
            ['Beban Usaha',              5106, 'Beban Telepon, Air dan Listrik'],
            ['Beban Usaha',              5107, 'Beban Iklan'],
            ['Beban Usaha',              5108, 'Beban Telepon'],
            ['Beban Usaha',              5109, 'Beban Listrik'],
            ['Beban di Luar Usaha',      5201, 'Beban Bunga'],
        ];

        $tabel = $this->db->table('akun3s');

        foreach ($data as [$namaAkun2, $kode, $nama]) {
            // cari akun 2 berdasarkan nama, ambil id dan akun 1 induknya
            $akun2 = $this->db->table('akun2s')->where('nama_akun2', $namaAkun2)->get()->getRow();

            if (! $akun2) {
                echo "Dilewati ($nama): Akun 2 '$namaAkun2' tidak ditemukan.\n";
                continue;
            }

            // jangan masukkan dua kali kalau seeder dijalankan ulang
            if ($tabel->where('kode_akun3', $kode)->countAllResults() > 0) {
                continue;
            }

            $tabel->insert([
                'kode_akun3' => $kode,
                'nama_akun3' => $nama,
                'kode_akun2' => $akun2->id_akun2,
                'kode_akun1' => $akun2->kode_akun1,
            ]);
        }
    }
}
