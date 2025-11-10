<?php

namespace App\Controllers;

use App\Models\SpbuModel;

class Spbu extends BaseController
{
    protected $spbuModel;

    public function __construct()
    {
        $this->spbuModel = new SpbuModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Data SPBU',
            'spbu' => $this->spbuModel->findAll()
        ];

        return view('templates/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah SPBU Baru'
        ];

        return view('templates/create', $data);
    }

    public function store()
    {
        // Validation
        if (!$this->validate($this->spbuModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_spbu' => $this->request->getPost('nama_spbu'),
            'alamat' => $this->request->getPost('alamat'),
            'latitude' => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude')
        ];

        if ($this->spbuModel->save($data)) {
            return redirect()->to('/spbu')->with('success', 'Data SPBU berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->spbuModel->errors());
        }
    }

    public function edit($id)
    {
        $spbu = $this->spbuModel->find($id);
        
        if (!$spbu) {
            return redirect()->to('/spbu')->with('error', 'Data SPBU tidak ditemukan');
        }

        $data = [
            'title' => 'Edit SPBU',
            'spbu' => $spbu
        ];

        return view('templates/edit', $data);
    }

    public function update($id)
    {
        $spbu = $this->spbuModel->find($id);
        
        if (!$spbu) {
            return redirect()->to('/spbu')->with('error', 'Data SPBU tidak ditemukan');
        }

        // Validation
        if (!$this->validate($this->spbuModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id' => $id,
            'nama_spbu' => $this->request->getPost('nama_spbu'),
            'alamat' => $this->request->getPost('alamat'),
            'latitude' => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude')
        ];

        if ($this->spbuModel->save($data)) {
            return redirect()->to('/spbu')->with('success', 'Data SPBU berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->spbuModel->errors());
        }
    }

    public function delete($id)
{
    $spbu = $this->spbuModel->find($id);
    
    if (!$spbu) {
        return redirect()->to('/spbu')->with('error', 'Data SPBU tidak ditemukan');
    }
    if ($this->spbuModel->where('id', $id)->delete()) {
        return redirect()->to('/spbu')->with('success', 'Data SPBU berhasil dihapus');
    } else {
        return redirect()->to('/spbu')->with('error', 'Gagal menghapus data SPBU');
    }
    }
}