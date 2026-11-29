<?php
/** @var string $title */

use App\Controllers\Kategori;

/** @var string $action */
/** @var array $kategori */
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<h3>Jumlah Kategori: <?= count($kategori) ?></h3>

<?php if (session()->getFlashdata('success')): ?>
    <p class="ok"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
    <p class="gagal"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif ?>

<p><a href="<?= site_url('kategori/new') ?>">+ Tambah kategori</a></p>

<table>
    <tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
    <?php foreach ($kategori as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= esc($row['nama']) ?></td>
            <td>
                <a href="<?= site_url('kategori/' . $row['id'] . '/edit') ?>">Edit</a>
                <form class="inline" method="post"
                      action="<?= site_url('kategori/' . $row['id'] . '/delete') ?>"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    <?= csrf_field() ?>
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
</table>
<?= $this->endSection() ?>