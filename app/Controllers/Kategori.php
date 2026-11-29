<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Kategori extends BaseController
{
    public function index()
    {
        $model = new KategoriModel();

        return view('kategori/index', [
            'title' => 'Daftar Kategori',
            'kategori' => $model->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('kategori/form', [
            'title' => 'Tambah Kategori',
            'action' => site_url('kategori'),
            'kategori' => null,
        ]);
    }

    public function create()
    {
        $model = new KategoriModel();
        $data = ['nama' => $this->request->getPost('nama')];

        if ($model->insert($data) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to(site_url('kategori'))->with('success', 'kategori ditambahkan.');
    }

    public function edit($id)
    {
        return view('kategori/form', [
            'title' => 'Edit Kategori',
            'action' => site_url('kategori/' . $id),
            'kategori' => $this->cari($id), 
        ]);
    }

    public function update($id)
    {
        $this->cari($id);

        $model = new KategoriModel();
        $data = [
            'id' => $id, 
            'nama' => $this->request->getPost('nama'),
        ];

        if ($model->save($data) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to(site_url('kategori'))->with('success', 'Kategori diperbarui.');
    }

    public function delete($id)
    {
        $this->cari($id);

        $dipakai = db_connect()->table('produk')
            ->where('kategori_id', $id)
            ->countAllResults();

        if ($dipakai > 0) {
            return redirect()->to(site_url('kategori'))
                ->with('error', 'Kategori masih dipakai' . $dipakai . 'produk');
        }

        $model = new KategoriModel();
        $model->delete($id);

        return redirect()->to(site_url('kategori'))->with('success', 'Kategori dihapus.');
    }

    private function cari($id): array
    {
        $model    = new KategoriModel();
        $kategori = $model->find($id);

        if ($kategori === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $kategori;
    }
}
