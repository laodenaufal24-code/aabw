<?php

namespace App\Controllers;

use App\Models\ModelAkun3;
use App\Models\ModelNilai;
use App\Models\ModelStatus;
use App\Models\ModelTransaksi;
use CodeIgniter\RESTful\ResourceController;

class Transaksi extends ResourceController
{
    protected $objTransaksi;
    protected $objNilai;
    protected $objAkun3;
    protected $objStatus;
    protected $db;

    public function __construct()
    {
        $this->objTransaksi = new ModelTransaksi();
        $this->objNilai     = new ModelNilai();
        $this->objAkun3     = new ModelAkun3();
        $this->objStatus    = new ModelStatus();
        $this->db           = \Config\Database::connect();
    }

    private function rules(): array
    {
        return [
            'tanggal'   => 'required',
            'deskripsi' => 'required',
            'ketjurnal' => 'required|max_length[100]',
        ];
    }

    /**
     * Daftar seluruh transaksi (GET /transaksi)
     */
    public function index()
    {
        $data = [
            'title'       => 'Transaksi',
            'dttransaksi' => $this->objTransaksi->findAll(),
        ];

        return view('transaksi/index', $data);
    }

    /**
     * Form tambah transaksi baru (GET /transaksi/new)
     */
    public function new()
    {
        $data = [
            'title'    => 'Tambah Transaksi',
            'kwitansi' => $this->objTransaksi->noKwitansi(),
            'dtakun3'  => $this->objAkun3->findAll(),
            'dtstatus' => $this->objStatus->findAll(),
        ];

        return view('transaksi/new', $data);
    }

    /**
     * Simpan transaksi baru beserta detail nilai debit/kredit (POST /transaksi)
     */
    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $kode_akun3 = (array) $this->request->getVar('kode_akun3');
        $debit      = (array) $this->request->getVar('debit');
        $kredit     = (array) $this->request->getVar('kredit');
        $id_status  = (array) $this->request->getVar('id_status');

        $data2 = [];
        $count = count($kode_akun3);
        for ($i = 0; $i < $count; $i++) {
            if (empty($kode_akun3[$i]) || empty($id_status[$i])) {
                continue;
            }
            $data2[] = [
                'kode_akun3' => (int) $kode_akun3[$i],
                'debit'      => (float) ($debit[$i] ?? 0),
                'kredit'     => (float) ($kredit[$i] ?? 0),
                'id_status'  => (int) $id_status[$i],
            ];
        }

        if (empty($data2)) {
            return redirect()->back()->withInput()
                ->with('error', 'Minimal satu baris rincian akun dan status harus diisi.');
        }

        $this->db->transStart();

        $nama1 = $this->objTransaksi->noKwitansi();
        $data1 = [
            'kwitansi'  => $nama1,
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'ketjurnal' => $this->request->getVar('ketjurnal'),
        ];

        // Simpan data ke tabel transaksi
        $this->objTransaksi->insert($data1);
        $id_transaksi = $this->objTransaksi->insertID();

        foreach ($data2 as &$row) {
            $row['id_transaksi'] = $id_transaksi;
        }
        unset($row);

        // Simpan detail nilai ke tabel nilai
        $this->objNilai->insertBatch($data2);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan data transaksi.');
        }

        return redirect()->to(site_url('transaksi'))->with('success', 'Data Berhasil di Simpan');
    }

    /**
     * Tampilkan detail transaksi (GET /transaksi/show/(:num) atau /transaksi/(:num))
     */
    public function show($id = null)
    {
        $transaksi = $this->objTransaksi->find($id);
        if (! $transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Transaksi Dengan ID $id Tidak Ditemukan");
        }

        $data = [
            'title'       => 'Detail Transaksi',
            'dttransaksi' => $transaksi,
            'dtnilai'     => $this->objNilai->ambilrelasiid($id),
        ];

        return view('transaksi/show', $data);
    }

    /**
     * Form edit transaksi (GET /transaksi/edit/(:num) atau /transaksi/(:num)/edit)
     */
    public function edit($id = null)
    {
        $transaksi = $this->objTransaksi->find($id);
        if (! $transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Transaksi Dengan ID $id Tidak Ditemukan");
        }

        $data = [
            'title'       => 'Edit Transaksi',
            'dttransaksi' => $transaksi,
            'dtnilai'     => $this->objNilai->ambilrelasiid($id),
            'dtakun3'     => $this->objAkun3->findAll(),
            'dtstatus'    => $this->objStatus->findAll(),
        ];

        return view('transaksi/edit', $data);
    }

    /**
     * Update data transaksi & nilai (POST /transaksi/update/(:num) atau PUT /transaksi/(:num))
     */
    public function update($id = null)
    {
        $transaksi = $this->objTransaksi->find($id);
        if (! $transaksi) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Data tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $id_nilai   = (array) $this->request->getVar('id_nilai');
        $kode_akun3 = (array) $this->request->getVar('kode_akun3');
        $debit      = (array) $this->request->getVar('debit');
        $kredit     = (array) $this->request->getVar('kredit');
        $id_status  = (array) $this->request->getVar('id_status');

        $updateRows = [];
        $insertRows = [];
        $keptIds    = [];

        $count = count($kode_akun3);
        for ($i = 0; $i < $count; $i++) {
            if (empty($kode_akun3[$i]) || empty($id_status[$i])) {
                continue;
            }

            $nid = isset($id_nilai[$i]) ? (int) $id_nilai[$i] : 0;
            if ($nid > 0) {
                $keptIds[]    = $nid;
                $updateRows[] = [
                    'id_nilai'   => $nid,
                    'kode_akun3' => (int) $kode_akun3[$i],
                    'debit'      => (float) ($debit[$i] ?? 0),
                    'kredit'     => (float) ($kredit[$i] ?? 0),
                    'id_status'  => (int) $id_status[$i],
                ];
            } else {
                $insertRows[] = [
                    'id_transaksi' => (int) $id,
                    'kode_akun3'   => (int) $kode_akun3[$i],
                    'debit'        => (float) ($debit[$i] ?? 0),
                    'kredit'       => (float) ($kredit[$i] ?? 0),
                    'id_status'    => (int) $id_status[$i],
                ];
            }
        }

        if (empty($updateRows) && empty($insertRows)) {
            return redirect()->back()->withInput()
                ->with('error', 'Minimal satu baris rincian akun dan status harus diisi.');
        }

        $this->db->transStart();

        $data1 = [
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'ketjurnal' => $this->request->getVar('ketjurnal'),
        ];

        // Update header transaksi
        $this->objTransaksi->update($id, $data1);

        // Hapus baris nilai lama yang dihapus user pada saat edit
        $builderNilai = $this->db->table('tbl_nilai')->where('id_transaksi', $id);
        if (! empty($keptIds)) {
            $builderNilai->whereNotIn('id_nilai', $keptIds)->delete();
        } else {
            $builderNilai->delete();
        }

        // Update baris nilai yang sudah ada
        if (! empty($updateRows)) {
            $this->objNilai->updateBatch($updateRows, 'id_nilai');
        }

        // Insert baris nilai baru jika ada penambahan baris saat edit
        if (! empty($insertRows)) {
            $this->objNilai->insertBatch($insertRows);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal memperbarui data transaksi.');
        }

        return redirect()->to(site_url('transaksi'))->with('success', 'Data Berhasil di Update');
    }

    /**
     * Hapus transaksi beserta nilai detailnya (GET/POST/DELETE)
     */
    public function delete($id = null)
    {
        $transaksi = $this->objTransaksi->find($id);
        if (! $transaksi) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Data tidak ditemukan.');
        }

        $this->db->transStart();
        $this->db->table('tbl_nilai')->where('id_transaksi', $id)->delete();
        $this->objTransaksi->delete($id);
        $this->db->transComplete();

        return redirect()->to(site_url('transaksi'))->with('success', 'Data Berhasil di Hapus');
    }

    /**
     * Endpoint JSON daftar Akun 3 untuk FormSelectAkun (AJAX)
     */
    public function akun3()
    {
        $result = $this->objAkun3->findAll();
        return $this->response->setJSON($result);
    }

    /**
     * Endpoint JSON daftar Status untuk FormSelectStatus (AJAX)
     */
    public function status()
    {
        $result = $this->objStatus->findAll();
        return $this->response->setJSON($result);
    }
}
