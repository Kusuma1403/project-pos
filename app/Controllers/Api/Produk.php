<?php

namespace App\Controllers\Api;

use App\Models\ProdukModel;
use CodeIgniter\RESTful\ResourceController;

class Produk extends ResourceController
{
    protected $modelName = ProdukModel::class;
    protected $format    = 'json';

    // GET /api/produk
    public function index()
    {
        return $this->respond(['data' => $this->model->withKategori()->findAll()]);
    }

    // GET /api/produk/5
    public function show($id = null)
    {
        $produk = $this->model->withKategori()->find($id);
        if (! $produk) {
            return $this->failNotFound('Produk tidak ditemukan.');
        }

        return $this->respond(['data' => $produk]);
    }

    // POST /api/produk   (body JSON)
    public function create()
    {
        $data = $this->request->getJSON(true) ?? [];

        if (! $this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated(['data' => $this->model->find($this->model->getInsertID())]);
    }

    // PUT /api/produk/5   (body JSON)
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('Produk tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? [];

        if (! $this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond(['data' => $this->model->find($id)]);
    }

    // DELETE /api/produk/5
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('Produk tidak ditemukan.');
        }
        $this->model->delete($id);

        return $this->respondDeleted(['pesan' => 'Produk dihapus.']);
    }
}