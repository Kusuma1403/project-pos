<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('kategori')->insertBatch([
            ['nama' => 'Makanan'],
            ['nama' => 'Minuman'],
            ['nama' => 'Alat Tulis'],
        ]);

        // ambil id kategori, kuncinya nama kategori
        $kategori = array_column(
            $this->db->table('kategori')->get()->getResultArray(),
            'id',
            'nama'
        );

        $this->db->table('produk')->insertBatch([
            ['kategori_id' => $kategori['Makanan'],    'nama' => 'Roti Tawar',         'harga' => 15000, 'stok' => 20],
            ['kategori_id' => $kategori['Minuman'],    'nama' => 'Air Mineral 600 ml', 'harga' => 4000,  'stok' => 50],
            ['kategori_id' => $kategori['Alat Tulis'], 'nama' => 'Pulpen Hitam',       'harga' => 3500,  'stok' => 100],
            ['kategori_id' => $kategori['Makanan'],    'nama' => 'Snack Potato Chips',         'harga' => 12000, 'stok' => 15],
            ['kategori_id' => $kategori['Minuman'],    'nama' => 'Teh Melati', 'harga' => 5000,  'stok' => 30],
            ['kategori_id' => $kategori['Alat Tulis'], 'nama' => 'Penghapus',       'harga' => 1500,  'stok' => 40],
        ]);
    }
}
