<?php
/** @var string $title */
/** @var string $action */
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | POS</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 2rem auto; padding: 0 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #ddd; padding: .5rem; text-align: left; }
        .ok { color: #166534; }
        .gagal { color: #b91c1c; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <?php if (auth()->loggedIn()): ?>
        <p>
            Masuk sebagai <b><?= esc(auth()->user()->username) ?></b>
            (<?= esc(implode(', ', auth()->user()->getGroups() ?? [])) ?>)  |
            <a href="<?= site_url('logout') ?>">Keluar</a>
        </p>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
</body>

</html>