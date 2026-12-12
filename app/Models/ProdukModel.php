<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama','harga','stok','kategori_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama'        => 'required|min_length[3]|max_length[150]',
        'harga'       => 'required|is_natural_no_zero',
        'stok'        => 'required|is_natural',
        'kategori_id' => 'required|is_natural_no_zero|is_not_unique[kategori.id]',
    ];
    protected $validationMessages   = [
        'nama' => [
            'required' => 'Nama produk wajib diisi.',
            'min_length' => 'Nama produk minimal 3 karakter.',
            'max_length' => 'Nama produk maksimal 150 karakter.',
        ],
        'harga' => [
            'required' => 'Harga wajib diisi.',
            'is_natural_no_zero' => 'Harga harus angka bulat lebih dari 0.',
        ],
        'stok' => [
            'required' => 'Stok wajib diisi.',
            'is_natural' => 'Stok harus angka bulat, minimal 0.',
        ],
        'kategori_id' => [
            'required' => 'Kategori wajib dipilih.',
            'is_not_unique' => 'Kategori tidak ditemukan.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function withKategori()
    {
        return $this->select('produk.*, kategori.nama AS kategori_nama')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left');
    }
}
