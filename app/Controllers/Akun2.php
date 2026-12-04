<?php

namespace App\Controllers;

use App\Models\ModelAkun2;
use CodeIgniter\RESTful\ResourceController;

class Akun2 extends ResourceController
{
    protected $objAkun2;
    protected $db;

    public function __construct()
    {
        $this->objAkun2 = new ModelAkun2();
        $this->db       = \Config\Database::connect();
    }

    private function rules(): array
    {
        return [
            'kode_akun1' => 'required',
            'kode_akun2' => 'required|max_length[20]',
            'nama_akun2' => 'required|max_length[100]',
        ];
    }

    private function dataAkun1()
    {
        return $this->db->table('akun1s')->get()->getResult();
    }

    private function inputData(): array
    {
        return [
            'kode_akun1' => $this->request->getPost('kode_akun1'),
            'kode_akun2' => $this->request->getPost('kode_akun2'),
            'nama_akun2' => $this->request->getPost('nama_akun2'),
        ];
    }

    public function index()
    {
        $data['dtakun2'] = $this->objAkun2->ambilrelasi();
        return view('akun2/index', $data);
    }

    public function new()
    {
        $data['dtakun1'] = $this->dataAkun1();
        return view('akun2/new', $data);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->objAkun2->insert($this->inputData());
        return redirect()->to(site_url('akun2'))->with('success', 'Data berhasil disimpan');
    }

    public function edit($id = null)
    {
        $akun2 = $this->objAkun2->find($id);
        if (! $akun2) {
            return redirect()->to(site_url('akun2'))->with('error', 'Data tidak ditemukan.');
        }

        $data['akun2']   = $akun2;
        $data['dtakun1'] = $this->dataAkun1();
        return view('akun2/edit', $data);
    }

    public function update($id = null)
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->objAkun2->update($id, $this->inputData());
        return redirect()->to(site_url('akun2'))->with('success', 'Data berhasil diubah');
    }

    public function delete($id = null)
    {
        $this->objAkun2->delete($id);
        return redirect()->to(site_url('akun2'))->with('success', 'Data berhasil dihapus');
    }
}
