<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederPenyesuaianKomak extends Seeder
{
    public function run()
    {
        $penyesuaian = [
            [
                'tanggal'   => '2025-12-31',
                'deskripsi' => 'Sewa gedung selama 6 bulan dibayar 2 Desember 2025 sebesar Rp 15.000.000 (Pengakuan beban sewa bulan Des)',
                'nilai'     => 15000000,
                'waktu'     => 6,
                'jumlah'    => 2500000,
                'nilai_detail' => [
                    ['kode_akun3' => 5102, 'debit' => 2500000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 1103, 'debit' => 0, 'kredit' => 2500000, 'id_status' => 5],
                ]
            ],
            [
                'tanggal'   => '2025-12-31',
                'deskripsi' => 'Asuransi untuk 1 tahun dibayar 5 Desember 2025 sebesar Rp 4.200.000 (Pengakuan beban asuransi Des)',
                'nilai'     => 4200000,
                'waktu'     => 12,
                'jumlah'    => 350000,
                'nilai_detail' => [
                    ['kode_akun3' => 5105, 'debit' => 350000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 1104, 'debit' => 0, 'kredit' => 350000, 'id_status' => 5],
                ]
            ],
            [
                'tanggal'   => '2025-12-31',
                'deskripsi' => 'Peralatan kantor disusutkan sebesar Rp 7.200.000 per tahun (Penyusutan P. Kantor bln Des)',
                'nilai'     => 7200000,
                'waktu'     => 12,
                'jumlah'    => 600000,
                'nilai_detail' => [
                    ['kode_akun3' => 5104, 'debit' => 600000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 1202, 'debit' => 0, 'kredit' => 600000, 'id_status' => 5],
                ]
            ],
            [
                'tanggal'   => '2025-12-31',
                'deskripsi' => 'Perlengkapan yang masih tersisa sebesar Rp 3.200.000 dari total Rp 4.200.000 (Pemakaian Per. Kantor bulan Des)',
                'nilai'     => 1000000,
                'waktu'     => 1,
                'jumlah'    => 1000000,
                'nilai_detail' => [
                    ['kode_akun3' => 5103, 'debit' => 1000000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 1105, 'debit' => 0, 'kredit' => 1000000, 'id_status' => 5],
                ]
            ],
            [
                'tanggal'   => '2025-12-31',
                'deskripsi' => 'Pendapatan jasa yang telah selesai dikerjakan tetapi pembayarannya akan dilakukan 7 Januari 2026 sebesar Rp 2.500.000',
                'nilai'     => 2500000,
                'waktu'     => 1,
                'jumlah'    => 2500000,
                'nilai_detail' => [
                    ['kode_akun3' => 1102, 'debit' => 2500000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 4101, 'debit' => 0, 'kredit' => 2500000, 'id_status' => 5],
                ]
            ]
        ];

        $tabelPen = $this->db->table('tbl_penyesuaian');
        $tabelNilai = $this->db->table('tbl_nilaipenyesuaian');
        $now = date('Y-m-d H:i:s');

        foreach ($penyesuaian as $p) {
            $existing = $tabelPen->where('deskripsi', $p['deskripsi'])->get()->getRow();
            if ($existing) {
                continue;
            }

            $tabelPen->insert([
                'tanggal'    => $p['tanggal'],
                'deskripsi'  => $p['deskripsi'],
                'nilai'      => $p['nilai'],
                'waktu'      => $p['waktu'],
                'jumlah'     => $p['jumlah'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $idPenyesuaian = $this->db->insertID();

            foreach ($p['nilai_detail'] as $nd) {
                $tabelNilai->insert([
                    'id_penyesuaian' => $idPenyesuaian,
                    'kode_akun3'     => $nd['kode_akun3'],
                    'debit'          => $nd['debit'],
                    'kredit'         => $nd['kredit'],
                    'id_status'      => $nd['id_status'],
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }
        }
    }
}
