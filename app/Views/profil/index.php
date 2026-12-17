<?php
/** @var string $title */
/** @var \CodeIgniter\Shield\Entities\User $user */
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<ul>
    <li>Username: <?= esc($user->username) ?></li>
    <li>Email: <?= esc($user->email) ?></li>
</ul>

<?php if (session()->getFlashdata('token')): ?>
    <p>Token (salin sekarang, tidak ditampilkan lagi):<br>
    <code><?= esc(session()->getFlashdata('token')) ?></code></p>
<?php endif ?>
<form action="<?= site_url('profil/token') ?>" method="post">
    <?= csrf_field() ?>
    <button type="submit">Buat token API</button>
</form>

<?= $this->endSection() ?>