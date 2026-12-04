<?php

namespace App\Controllers;

use App\Models\ModelAkun3;
use CodeIgniter\RESTful\ResourceController;

class Akun3 extends ResourceController
{
    protected $objAkun3;
    protected $db;

    public function __construct()
    {
        $this->objAkun3 = new ModelAkun3();
        $this->db       = \Config\Database::connect();
    }

    private function rules(): array
    {
        return [
            'kode_akun1' => 'required|is_natural_no_zero',
            'kode_akun2' => 'required|is_natural_no_zero',
            'kode_akun3' => 'required|is_natural_no_zero',
            'nama_akun3' => 'required|max_length[50]',
        ];
    }

    private function dataAkun1()
    {
        return $this->db->table('akun1s')->get()->getResult();
    }

    private function dataAkun2()
    {
        return $this->db->table('akun2s')->get()->getResult();
    }

    private function inputData(): array
    {
        return [
            'kode_akun1' => $this->request->getPost('kode_akun1'),
            'kode_akun2' => $this->request->getPost('kode_akun2'),
            'kode_akun3' => $this->request->getPost('kode_akun3'),
            'nama_akun3' => $this->request->getPost('nama_akun3'),
        ];
    }

    // pastikan akun2 yang dipilih memang anak dari akun1 yang dipilih
    private function relasiValid(array $in): bool
    {
        $akun2 = $this->db->table('akun2s')->where('id_akun2', $in['kode_akun2'])->get()->getRow();
        return $akun2 && (int) $akun2->kode_akun1 === (int) $in['kode_akun1'];
    }

    public function index()
    {
        $data['dtakun3'] = $this->objAkun3->ambilrelasi();
        return view('akun3/index', $data);
    }

    public function new()
    {
        $data['dtakun1'] = $this->dataAkun1();
        $data['dtakun2'] = $this->dataAkun2();
        return view('akun3/new', $data);
    }

    public function create()
    {
        $in = $this->inputData();

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }
        if (! $this->relasiValid($in)) {
            return redirect()->back()->withInput()
                ->with('error', 'Akun 2 yang dipilih bukan bagian dari Akun 1 tersebut.');
        }

        $this->objAkun3->insert($in);
        return redirect()->to(site_url('akun3'))->with('success', 'Data berhasil disimpan');
    }

    public function edit($id = null)
    {
        $akun3 = $this->objAkun3->find($id);
        if (! $akun3) {
            return redirect()->to(site_url('akun3'))->with('error', 'Data tidak ditemukan.');
        }

        $data['akun3']   = $akun3;
        $data['dtakun1'] = $this->dataAkun1();
        $data['dtakun2'] = $this->dataAkun2();
        return view('akun3/edit', $data);
    }

    public function update($id = null)
    {
        $in = $this->inputData();

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }
        if (! $this->relasiValid($in)) {
            return redirect()->back()->withInput()
                ->with('error', 'Akun 2 yang dipilih bukan bagian dari Akun 1 tersebut.');
        }

        $this->objAkun3->update($id, $in);
        return redirect()->to(site_url('akun3'))->with('success', 'Data berhasil diubah');
    }

    public function delete($id = null)
    {
        $this->objAkun3->delete($id);
        return redirect()->to(site_url('akun3'))->with('success', 'Data berhasil dihapus');
    }
}
