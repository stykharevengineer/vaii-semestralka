<?php

/** @var \App\Models\User[] $users */
/** @var int $recordCount */
/** @var int $reviewCount */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="page-head">
    <h1>Administrácia</h1>
    <a href="<?= $link->url('record.add') ?>" class="btn btn-primary">+ Pridať platňu</a>
</div>

<div class="stats">
    <div class="card stat">
        <strong><?= $recordCount ?></strong>
        <span class="muted">platní v katalógu</span>
    </div>
    <div class="card stat">
        <strong><?= $reviewCount ?></strong>
        <span class="muted">recenzií</span>
    </div>
    <div class="card stat">
        <strong><?= count($users) ?></strong>
        <span class="muted">používateľov</span>
    </div>
</div>

<h2>Používatelia</h2>
<table class="data-table">
    <thead>
    <tr>
        <th>Prihlasovacie meno</th>
        <th>Rola</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $listedUser) { ?>
        <tr>
            <td data-label="Meno"><?= e($listedUser->getLogin()) ?></td>
            <td data-label="Rola"><?= $listedUser->isAdmin() ? 'správca' : 'používateľ' ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
