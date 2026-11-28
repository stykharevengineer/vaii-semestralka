<?php

/** @var \App\Models\Record[] $records */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="page-head">
    <h1>Katalóg platní</h1>
    <a href="<?= $link->url('record.add') ?>" class="btn btn-primary">+ Pridať platňu</a>
</div>

<?php if (count($records) === 0) { ?>
    <p class="card">V katalógu zatiaľ nie sú žiadne platne.</p>
<?php } else { ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Názov</th>
                <th>Interpret</th>
                <th>Žáner</th>
                <th>Rok</th>
                <th>Recenzie</th>
                <th>Akcie</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($records as $record) { ?>
                <tr>
                    <td data-label="Názov">
                        <a href="<?= $link->url('record.detail', ['id' => $record->getId()]) ?>">
                            <strong><?= e($record->getTitle()) ?></strong>
                        </a>
                    </td>
                    <td data-label="Interpret"><?= e($record->getArtist()) ?></td>
                    <td data-label="Žáner"><?= e($record->getGenre()) ?></td>
                    <td data-label="Rok"><?= $record->getReleaseYear() ?></td>
                    <td data-label="Recenzie">
                        <a href="<?= $link->url('review.index', ['recordId' => $record->getId()]) ?>">
                            <?= count($record->getReviews()) ?>
                        </a>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="<?= $link->url('record.edit', ['id' => $record->getId()]) ?>"
                               class="btn btn-small btn-outline">Upraviť</a>
                            <form method="post" action="<?= $link->url('record.delete') ?>"
                                  data-confirm="Naozaj chcete platňu „<?= e($record->getTitle()) ?>“ zmazať? Zmažú sa aj všetky jej recenzie.">
                                <input type="hidden" name="id" value="<?= $record->getId() ?>">
                                <button type="submit" class="btn btn-small btn-danger">Zmazať</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
