<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Akun1 extends BaseController
{
    protected string $table = 'akun1s';

    /**
     * Daftar akun. View: akun1/index
     */
    public function index()
    {
        $data = [
            'title'   => 'Akun1',
            'dtakun1' => $this->db->table($this->table)->get()->getResult(),
        ];

        return view('akun1/index', $data);
    }

    /**
     * Form tambah data. View: akun1/new
     */
    public function new()
    {
        return view('akun1/new', ['title' => 'Tambah Akun1']);
    }

    /**
     * Simpan data baru (POST akun1)
     */
    public function store()
    {
        $data = $this->getInput();

        if ($data['kode_akun1'] === '' || $data['nama_akun1'] === '') {
            return redirect()->back()->withInput()->with('error', 'Kode dan nama akun wajib diisi');
        }

        $this->db->table($this->table)->insert($data);
        return redirect()->to(site_url('akun1'))->with('success', 'Data berhasil disimpan');
    }

    /**
     * Form edit (GET akun1/edit/ID). View: akun1/edit
     */
    public function edit($id = null)
    {
        $row = $this->findOrFail($id);

        return view('akun1/edit', [
            'title'   => 'Edit Akun1',
            'dtakun1' => $row,
        ]);
    }

    /**
     * Simpan perubahan (POST akun1/update/ID atau PUT akun1/edit/ID)
     */
    public function update($id = null)
    {
        $this->findOrFail($id);

        $data = $this->getInput();

        if ($data['kode_akun1'] === '' || $data['nama_akun1'] === '') {
            return redirect()->back()->withInput()->with('error', 'Kode dan nama akun wajib diisi');
        }

        $this->db->table($this->table)->where('id_akun1', $id)->update($data);

        return redirect()->to(site_url('akun1'))->with('success', 'Data berhasil diupdate');
    }

    /**
     * Hapus data (GET/POST/DELETE akun1/delete/ID).
     * Nama method harus `delete` karena Routes.php memanggil Akun1::delete.
     */
    public function delete($id = null)
    {
        $this->findOrFail($id);

        $this->db->table($this->table)->where('id_akun1', $id)->delete();

        return redirect()->to(site_url('akun1'))->with('success', 'Data berhasil dihapus');
    }

    /* ---------------------------------------------------------------
     * Helper
     * ------------------------------------------------------------- */

    /**
     * Ambil input form yang diizinkan saja.
     */
    private function getInput(): array
    {
        return [
            'kode_akun1' => trim((string) $this->request->getVar('kode_akun1')),
            'nama_akun1' => trim((string) $this->request->getVar('nama_akun1')),
        ];
    }

    /**
     * Cari baris berdasarkan ID, kalau tidak ada tampilkan 404.
     */
    private function findOrFail($id)
    {
        if ($id === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $row = $this->db->table($this->table)->getWhere(['id_akun1' => $id])->getRow();

        if ($row === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $row;
    }
}
