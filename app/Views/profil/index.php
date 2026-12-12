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
<?= $this->endSection() ?>