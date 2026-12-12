<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;


class Produk extends BaseController
{
    public function index()
    {
        $model = new ProdukModel();

        return view('produk/index', [
            'title' => 'Daftar Produk',
            'produk' => $model->withKategori()->orderBy('produk.nama', 'ASC')->paginate(3),
            'pager' => $model->pager,
        ]);
    }

    public function new()
    {
        return view('produk/form', [
            'title' => 'Tambah Produk',
            'action' => site_url('produk'),
            'produk' => null,
            'kategori' => (new KategoriModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        $model = new ProdukModel();
        $data = $this->request->getPost(['nama', 'harga', 'stok', 'kategori_id']);

        if ($model->insert($data) === false ) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to(site_url('produk'))->with('success', 'Produk ditambahkan.');
    }
    
    public function edit($id)
    {
        return view('produk/form', [
            'title' => 'Edit Produk',
            'action' => site_url('produk/' . $id),
            'produk' => $this->cari($id),
            'kategori' => (new KategoriModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $this->cari($id);

        $model = new ProdukModel();
        $data = $this->request->getPost(['nama', 'harga', 'stok', 'kategori_id']);
        $data['id'] = $id;

        if ($model->save($data) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to(site_url('produk'))->with('success', 'Produk diperbarui.');
    }

    public function delete($id)
    {
        $this->cari($id);

        (new ProdukModel())->delete($id);

        return redirect()->to(site_url('produk'))->with('success', 'Produk dihapus.');
    }

    private function cari($id): array
    {
        $produk = (new ProdukModel())->find($id);

        if($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return $produk;
    }
}
