<?php
/** @var string $title */
/** @var string $action */
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<?php foreach (session()->getFlashdata('errors') ?? [] as $pesan): ?>
    <p class="gagal"><?= esc($pesan) ?></p>
<?php endforeach ?>

<form method="post" action="<?= esc($action, 'attr') ?>">
    <?= csrf_field() ?>

    <label for="nama">Nama kategori</label>
    <input type="text" id="nama" name="nama"
           value="<?= old('nama') ?? esc($kategori['nama'] ?? '') ?>">

    <button type="submit">Simpan</button>
    <a href="<?= site_url('kategori') ?>">Batal</a>
</form>
<?= $this->endSection() ?>