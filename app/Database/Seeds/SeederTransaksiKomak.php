<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederTransaksiKomak extends Seeder
{
    public function run()
    {
        // Pastikan akun Beban Telepon (5108) dan Beban Listrik (5109) ada
        $tabelAkun3 = $this->db->table('akun3s');
        if ($tabelAkun3->where('kode_akun3', 5108)->countAllResults() === 0) {
            $tabelAkun3->insert([
                'kode_akun3' => 5108,
                'nama_akun3' => 'Beban Telepon',
                'kode_akun2' => 9,
                'kode_akun1' => 5,
            ]);
        }
        if ($tabelAkun3->where('kode_akun3', 5109)->countAllResults() === 0) {
            $tabelAkun3->insert([
                'kode_akun3' => 5109,
                'nama_akun3' => 'Beban Listrik',
                'kode_akun2' => 9,
                'kode_akun1' => 5,
            ]);
        }

        // 19 Transaksi Siklus Akuntansi AKN-IPB (Komak TI)
        $transaksi = [
            [
                'kwitansi'  => '0001',
                'tanggal'   => '2025-12-01',
                'deskripsi' => 'Tuan Najwan menyetorkan modal berupa uang tunai sebesar Rp30,000,000, perlengkapan kantor Rp3,000,000 dan peralatan kantor Rp35,000,000',
                'ketjurnal' => 'Penyetoran Modal',
                'nilai'     => [
                    ['kode_akun3' => 1101, 'debit' => 30000000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 1105, 'debit' => 3000000,  'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 1201, 'debit' => 35000000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 3101, 'debit' => 0, 'kredit' => 68000000, 'id_status' => 3],
                ],
            ],
            [
                'kwitansi'  => '0002',
                'tanggal'   => '2025-12-02',
                'deskripsi' => 'Pembayaran sewa gedung untuk 6 bulan sebesar Rp15,000,000',
                'ketjurnal' => 'Pembayaran sewa gedung',
                'nilai'     => [
                    ['kode_akun3' => 1103, 'debit' => 15000000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 15000000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0003',
                'tanggal'   => '2025-12-03',
                'deskripsi' => 'Membeli peralatan kantor secara kredit dari Toko Sempurna sebesar Rp5,000,000',
                'ketjurnal' => 'Membeli peralatan kantor',
                'nilai'     => [
                    ['kode_akun3' => 1201, 'debit' => 5000000, 'kredit' => 0, 'id_status' => 5],
                    ['kode_akun3' => 2101, 'debit' => 0, 'kredit' => 5000000, 'id_status' => 5],
                ],
            ],
            [
                'kwitansi'  => '0004',
                'tanggal'   => '2025-12-03',
                'deskripsi' => 'Menerima uang tunai dari klien sebagai uang muka jasa yang akan diberikan oleh perusahaan AKN-IPB sebesar Rp2,000,000',
                'ketjurnal' => 'Menerima uang muka atas jasa yang akan diberikan',
                'nilai'     => [
                    ['kode_akun3' => 1101, 'debit' => 2000000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 4103, 'debit' => 0, 'kredit' => 2000000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0005',
                'tanggal'   => '2025-12-05',
                'deskripsi' => 'Membayar premi asuransi untuk kelayakan dan kecelakaan untuk 1 tahun sebesar Rp4,200,000',
                'ketjurnal' => 'Membayar Premi Asuransi',
                'nilai'     => [
                    ['kode_akun3' => 1104, 'debit' => 4200000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 4200000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0006',
                'tanggal'   => '2025-12-07',
                'deskripsi' => 'Membayar iklan untuk sebuah surat kabar Radar Bogor sebesar Rp300,000',
                'ketjurnal' => 'Membayar Iklan',
                'nilai'     => [
                    ['kode_akun3' => 5107, 'debit' => 300000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 300000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0007',
                'tanggal'   => '2025-12-08',
                'deskripsi' => 'Membayar utang kepada Toko Makmur sebesar Rp2,500,000',
                'ketjurnal' => 'Membayar Utang usaha',
                'nilai'     => [
                    ['kode_akun3' => 2101, 'debit' => 2500000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 2500000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0008',
                'tanggal'   => '2025-12-10',
                'deskripsi' => 'Dilakukan jasa konsultasi untuk klien yang pembayarannya akan dilakukan kemudian sebesar Rp5,800,000',
                'ketjurnal' => 'Jasa konsul dengan piutang',
                'nilai'     => [
                    ['kode_akun3' => 1102, 'debit' => 5800000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 4101, 'debit' => 0, 'kredit' => 5800000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0009',
                'tanggal'   => '2025-12-15',
                'deskripsi' => 'Membayar gaji resepsionis untuk setengah bulan pertama sebesar Rp1,250,000',
                'ketjurnal' => 'Membayar gaji',
                'nilai'     => [
                    ['kode_akun3' => 5101, 'debit' => 1250000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 1250000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0010',
                'tanggal'   => '2025-12-16',
                'deskripsi' => 'Menerima pembayaran dari klien atas jasa yang telah diberikan pada 10 Desember 2025 sebesar Rp5,800,000',
                'ketjurnal' => 'Menerima pembayaran',
                'nilai'     => [
                    ['kode_akun3' => 1101, 'debit' => 5800000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 1102, 'debit' => 0, 'kredit' => 5800000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0011',
                'tanggal'   => '2025-12-17',
                'deskripsi' => 'Dilakukan jasa konsultasi untuk klien yang pembayaran jasanya akan dilakukan kemudian sebesar Rp 19.400.000',
                'ketjurnal' => 'Jasa konsultasi secara kredit',
                'nilai'     => [
                    ['kode_akun3' => 1102, 'debit' => 19400000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 4101, 'debit' => 0, 'kredit' => 19400000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0012',
                'tanggal'   => '2025-12-19',
                'deskripsi' => 'Membeli perlengkapan kantor secara tunai sebesar Rp 1.200.000',
                'ketjurnal' => 'Pembelian perlengkapan kantor tunai',
                'nilai'     => [
                    ['kode_akun3' => 1105, 'debit' => 1200000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 1200000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0013',
                'tanggal'   => '2025-12-20',
                'deskripsi' => 'Membayar rekening telepon bulan Desember sebesar Rp 350.000',
                'ketjurnal' => 'Pembayaran rekening telepon',
                'nilai'     => [
                    ['kode_akun3' => 5108, 'debit' => 350000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 350000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0014',
                'tanggal'   => '2025-12-20',
                'deskripsi' => 'Membayar rekening listrik bulan Desember sebesar Rp 170.000',
                'ketjurnal' => 'Pembayaran rekening listrik',
                'nilai'     => [
                    ['kode_akun3' => 5109, 'debit' => 170000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 170000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0015',
                'tanggal'   => '2025-12-24',
                'deskripsi' => 'Mencatat penerimaan kas dari klien atas tagihan jasa yang telah diberikan pada 17 Desember sebesar Rp 8.000.000',
                'ketjurnal' => 'Penerimaan sebagian piutang 17 Des',
                'nilai'     => [
                    ['kode_akun3' => 1101, 'debit' => 8000000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 1102, 'debit' => 0, 'kredit' => 8000000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0016',
                'tanggal'   => '2025-12-30',
                'deskripsi' => 'Membayar gaji resepsionis setengah bulan kedua sebesar Rp 1.250.000',
                'ketjurnal' => 'Pembayaran gaji resepsionis 1/2 bulan',
                'nilai'     => [
                    ['kode_akun3' => 5101, 'debit' => 1250000, 'kredit' => 0, 'id_status' => 2],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 1250000, 'id_status' => 2],
                ],
            ],
            [
                'kwitansi'  => '0017',
                'tanggal'   => '2025-12-30',
                'deskripsi' => 'Mencatat penerimaan dari klien atas tagihan jasa yang telah diberikan 17 Desember sebesar Rp 11.400.000',
                'ketjurnal' => 'Pelunasan piutang 17 Des',
                'nilai'     => [
                    ['kode_akun3' => 1101, 'debit' => 11400000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 1102, 'debit' => 0, 'kredit' => 11400000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0018',
                'tanggal'   => '2025-12-30',
                'deskripsi' => 'Dilakukan jasa konsultasi untuk klien yang pembayaran jasanya akan dilakukan kemudian sebesar Rp 3.000.000',
                'ketjurnal' => 'Jasa konsultasi secara kredit',
                'nilai'     => [
                    ['kode_akun3' => 1102, 'debit' => 3000000, 'kredit' => 0, 'id_status' => 1],
                    ['kode_akun3' => 4101, 'debit' => 0, 'kredit' => 3000000, 'id_status' => 1],
                ],
            ],
            [
                'kwitansi'  => '0019',
                'tanggal'   => '2025-12-30',
                'deskripsi' => 'Tuan Najwan mengambil uang kas dari perusahaan untuk keperluan pribadi sebesar Rp 1.200.000',
                'ketjurnal' => 'Pengambilan kas untuk keperluan pribadi',
                'nilai'     => [
                    ['kode_akun3' => 3201, 'debit' => 1200000, 'kredit' => 0, 'id_status' => 4],
                    ['kode_akun3' => 1101, 'debit' => 0, 'kredit' => 1200000, 'id_status' => 2],
                ],
            ],
        ];

        $tabelTrx = $this->db->table('tbl_transaksi');
        $tabelNilai = $this->db->table('tbl_nilai');
        $now = date('Y-m-d H:i:s');

        foreach ($transaksi as $t) {
            $existing = $tabelTrx->where('kwitansi', $t['kwitansi'])->get()->getRow();
            if ($existing) {
                continue;
            }

            $tabelTrx->insert([
                'kwitansi'   => $t['kwitansi'],
                'tanggal'    => $t['tanggal'],
                'deskripsi'  => $t['deskripsi'],
                'ketjurnal'  => $t['ketjurnal'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $idTransaksi = $this->db->insertID();

            foreach ($t['nilai'] as $n) {
                $tabelNilai->insert([
                    'id_transaksi' => $idTransaksi,
                    'kode_akun3'   => $n['kode_akun3'],
                    'debit'        => $n['debit'],
                    'kredit'       => $n['kredit'],
                    'id_status'    => $n['id_status'],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }
    }
}
