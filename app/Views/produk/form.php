<?php
/** @var string $title */
/** @var string $action */
/** @var array|null $produk */
/** @var array $kategori */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<?php foreach (session()->getFlashdata('errors') ?? [] as $pesan): ?>
    <p class="gagal"><?= esc($pesan) ?></p>
<?php endforeach ?>

<form method="post" action="<?= esc($action, 'attr') ?>">
    <?= csrf_field() ?>

    <p>
        <label for="nama">Nama produk</label><br>
        <input type="text" id="nama" name="nama"
               value="<?= old('nama') ?? esc($produk['nama'] ?? '') ?>">
    </p>

    <p>
        <label for="harga">Harga (Rp)</label><br>
        <input type="number" id="harga" name="harga" min="1"
               value="<?= old('harga') ?? esc($produk['harga'] ?? '') ?>">
    </p>

    <p>
        <label for="stok">Stok</label><br>
        <input type="number" id="stok" name="stok" min="0"
               value="<?= old('stok') ?? esc($produk['stok'] ?? '') ?>">
    </p>

    <p>
        <label for="kategori_id">Kategori</label><br>
        <select id="kategori_id" name="kategori_id">
            <option value="">-- pilih --</option>
            <?php $dipilih = (string) (old('kategori_id') ?? ($produk['kategori_id'] ?? '')); ?>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= esc($k['id'], 'attr') ?>"
                    <?= (string) $k['id'] === $dipilih ? 'selected' : '' ?>>
                    <?= esc($k['nama']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </p>

    <button type="submit">Simpan</button>
    <a href="<?= site_url('produk') ?>">Batal</a>
</form>
<?= $this->endSection() ?>