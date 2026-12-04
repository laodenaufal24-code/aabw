<?php

namespace App\Controllers;

use App\Models\ModelAkun3;
use App\Models\ModelNilaiPenyesuaian;
use App\Models\ModelPenyesuaian;
use App\Models\ModelStatus;
use CodeIgniter\RESTful\ResourceController;

class Penyesuaian extends ResourceController
{
    protected $objPenyesuaian;
    protected $objNilaiPenyesuaian;
    protected $objAkun3;
    protected $objStatus;
    protected $db;

    public function __construct()
    {
        $this->objPenyesuaian      = new ModelPenyesuaian();
        $this->objNilaiPenyesuaian = new ModelNilaiPenyesuaian();
        $this->objAkun3            = new ModelAkun3();
        $this->objStatus           = new ModelStatus();
        $this->db                  = \Config\Database::connect();
    }

    private function rules(): array
    {
        return [
            'tanggal'   => 'required',
            'deskripsi' => 'required',
            'nilai'     => 'required|numeric',
            'waktu'     => 'required|numeric',
        ];
    }

    /**
     * Daftar seluruh transaksi penyesuaian (GET /penyesuaian)
     */
    public function index()
    {
        $data = [
            'title'         => 'Transaksi Penyesuaian',
            'dtpenyesuaian' => $this->objPenyesuaian->findAll(),
        ];

        return view('penyesuaian/index', $data);
    }

    /**
     * Form tambah penyesuaian baru (GET /penyesuaian/new)
     */
    public function new()
    {
        $data = [
            'title'    => 'Tambah Penyesuaian',
            'dtakun3'  => $this->objAkun3->findAll(),
            'dtstatus' => $this->objStatus->findAll(),
        ];

        return view('penyesuaian/new', $data);
    }

    /**
     * Simpan penyesuaian baru beserta detail nilai debit/kredit (POST /penyesuaian)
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

        $nilai  = (float) $this->request->getVar('nilai');
        $waktu  = (int) $this->request->getVar('waktu');
        $jumlah = (float) $this->request->getVar('jumlah');
        if ($jumlah <= 0 && $waktu > 0) {
            $jumlah = $nilai / $waktu;
        }

        $this->db->transStart();

        $data1 = [
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'nilai'     => $nilai,
            'waktu'     => $waktu,
            'jumlah'    => $jumlah,
        ];

        // Simpan data ke tabel penyesuaian
        $this->objPenyesuaian->insert($data1);
        $id_penyesuaian = $this->objPenyesuaian->insertID();

        foreach ($data2 as &$row) {
            $row['id_penyesuaian'] = $id_penyesuaian;
        }
        unset($row);

        // Simpan detail nilai ke tabel nilaipenyesuaian
        $this->objNilaiPenyesuaian->insertBatch($data2);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan data penyesuaian.');
        }

        return redirect()->to(site_url('penyesuaian'))->with('success', 'Data Berhasil di Simpan');
    }

    /**
     * Tampilkan detail penyesuaian (GET /penyesuaian/show/(:num) atau /penyesuaian/(:num))
     */
    public function show($id = null)
    {
        $penyesuaian = $this->objPenyesuaian->find($id);
        if (! $penyesuaian) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Penyesuaian Dengan ID $id Tidak Ditemukan");
        }

        $data = [
            'title'              => 'Detail Penyesuaian',
            'dtpenyesuaian'      => $penyesuaian,
            'dtnilaipenyesuaian' => $this->objNilaiPenyesuaian->ambilrelasiid($id),
        ];

        return view('penyesuaian/show', $data);
    }

    /**
     * Form edit penyesuaian (GET /penyesuaian/edit/(:num) atau /penyesuaian/(:num)/edit)
     */
    public function edit($id = null)
    {
        $penyesuaian = $this->objPenyesuaian->find($id);
        if (! $penyesuaian) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Penyesuaian Dengan ID $id Tidak Ditemukan");
        }

        $data = [
            'title'              => 'Edit Penyesuaian',
            'dtpenyesuaian'      => $penyesuaian,
            'dtnilaipenyesuaian' => $this->objNilaiPenyesuaian->ambilrelasiid($id),
            'dtakun3'            => $this->objAkun3->findAll(),
            'dtstatus'           => $this->objStatus->findAll(),
        ];

        return view('penyesuaian/edit', $data);
    }

    /**
     * Update data penyesuaian & nilai penyesuaian (POST /penyesuaian/update/(:num) atau PUT /penyesuaian/(:num))
     */
    public function update($id = null)
    {
        $penyesuaian = $this->objPenyesuaian->find($id);
        if (! $penyesuaian) {
            return redirect()->to(site_url('penyesuaian'))->with('error', 'Data tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Mendukung input hidden bernama id_nilaipenyesuaian[] maupun id[] / id_nilai[]
        $id_nilai = (array) ($this->request->getVar('id_nilaipenyesuaian')
            ?? $this->request->getVar('id')
            ?? $this->request->getVar('id_nilai'));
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
                    'id_nilaipenyesuaian' => $nid,
                    'kode_akun3'          => (int) $kode_akun3[$i],
                    'debit'               => (float) ($debit[$i] ?? 0),
                    'kredit'              => (float) ($kredit[$i] ?? 0),
                    'id_status'           => (int) $id_status[$i],
                ];
            } else {
                $insertRows[] = [
                    'id_penyesuaian' => (int) $id,
                    'kode_akun3'     => (int) $kode_akun3[$i],
                    'debit'          => (float) ($debit[$i] ?? 0),
                    'kredit'         => (float) ($kredit[$i] ?? 0),
                    'id_status'      => (int) $id_status[$i],
                ];
            }
        }

        if (empty($updateRows) && empty($insertRows)) {
            return redirect()->back()->withInput()
                ->with('error', 'Minimal satu baris rincian akun dan status harus diisi.');
        }

        $nilai  = (float) $this->request->getVar('nilai');
        $waktu  = (int) $this->request->getVar('waktu');
        $jumlah = (float) $this->request->getVar('jumlah');
        if ($jumlah <= 0 && $waktu > 0) {
            $jumlah = $nilai / $waktu;
        }

        $this->db->transStart();

        $data1 = [
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'nilai'     => $nilai,
            'waktu'     => $waktu,
            'jumlah'    => $jumlah,
        ];

        // Update header penyesuaian
        $this->objPenyesuaian->update($id, $data1);

        // Hapus baris nilai lama yang dihapus user pada saat edit
        $builderNilai = $this->db->table('tbl_nilaipenyesuaian')->where('id_penyesuaian', $id);
        if (! empty($keptIds)) {
            $builderNilai->whereNotIn('id_nilaipenyesuaian', $keptIds)->delete();
        } else {
            $builderNilai->delete();
        }

        // Update baris nilai yang sudah ada
        if (! empty($updateRows)) {
            $this->objNilaiPenyesuaian->updateBatch($updateRows, 'id_nilaipenyesuaian');
        }

        // Insert baris nilai baru jika ada penambahan baris saat edit
        if (! empty($insertRows)) {
            $this->objNilaiPenyesuaian->insertBatch($insertRows);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Gagal memperbarui data penyesuaian.');
        }

        return redirect()->to(site_url('penyesuaian'))->with('success', 'Data Berhasil di Update');
    }

    /**
     * Hapus penyesuaian beserta nilai detailnya (GET/POST/DELETE)
     */
    public function delete($id = null)
    {
        $penyesuaian = $this->objPenyesuaian->find($id);
        if (! $penyesuaian) {
            return redirect()->to(site_url('penyesuaian'))->with('error', 'Data tidak ditemukan.');
        }

        $this->db->transStart();
        $this->db->table('tbl_nilaipenyesuaian')->where('id_penyesuaian', $id)->delete();
        $this->objPenyesuaian->delete($id);
        $this->db->transComplete();

        return redirect()->to(site_url('penyesuaian'))->with('success', 'Data Berhasil di Hapus');
    }

    /**
     * Endpoint JSON daftar Akun 3 (AJAX)
     */
    public function akun3()
    {
        return $this->response->setJSON($this->objAkun3->findAll());
    }

    /**
     * Endpoint JSON daftar Status (AJAX)
     */
    public function status()
    {
        return $this->response->setJSON($this->objStatus->findAll());
    }
}
