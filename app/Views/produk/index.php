<?php
/** @var string $title */
/** @var array $produk */
/** @var \CodeIgniter\Pager\Pager $pager */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<?php if (session()->getFlashdata('success')): ?>
    <p class="ok"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
    <p class="gagal"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif ?>


<?php if (auth()->user()->can('produk.kelola')): ?>
    <p><a href="<?= site_url('produk/new') ?>">+ Tambah produk</a></p>
<?php endif ?>

<?php if ($produk === []): ?>
    <p>Belum ada produk.</p>
<?php else: ?>
<table>
    <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Nilai Stok</th><?php if (auth()->user()->can('produk.kelola')): ?><th>Aksi</th><?php endif ?></tr>
    <?php foreach ($produk as $row): ?>
        <tr>
            <td><?= esc($row['nama']) ?></td>
            <td><?= esc($row['kategori_nama'] ?? '-') ?></td>
            <td>Rp <?= number_format((float) $row['harga'], 0, ',', '.') ?></td>
            <td>
                <?= esc($row['stok']) ?>
                <?php if ((int) $row['stok'] < 5): ?>
                    <span class="gagal">Hampir Habis</span>
                <?php endif ?>
            </td>
            <td>Rp <?= number_format((float) $row['harga'] * (int) $row['stok'], 0, ',', '.') ?></td>
            <?php if (auth()->user()->can('produk.kelola')): ?>
            <td>
                <a href="<?= site_url('produk/' . $row['id'] . '/edit') ?>">Edit</a>
                <form class="inline" method="post"
                      action="<?= site_url('produk/' . $row['id'] . '/delete') ?>"
                      onsubmit="return confirm('Hapus produk ini?')">
                    <?= csrf_field() ?>
                    <button type="submit">Hapus</button>
                </form>
            </td>
            <?php endif ?>
        </tr>
    <?php endforeach ?>
</table>

<?= $pager->links() ?>
<?php endif ?>
<?= $this->endSection() ?>