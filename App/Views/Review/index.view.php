<?php

/** @var \App\Models\Review[] $reviews */
/** @var \App\Models\Record[] $records */
/** @var int $selectedRecordId */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="page-head">
    <h1>Recenzie</h1>
    <a href="<?= $link->url('review.add', ['recordId' => $selectedRecordId ?: null]) ?>" class="btn btn-primary">+ Pridať recenziu</a>
</div>

<form method="get" action="<?= $link->url('review.index') ?>" class="filter-form card">
    <input type="hidden" name="c" value="review">
    <label for="filter-record" class="form-label">Platňa</label>
    <select id="filter-record" name="recordId">
        <option value="">Všetky platne</option>
        <?php foreach ($records as $record) { ?>
            <option value="<?= $record->getId() ?>" <?= $record->getId() === $selectedRecordId ? 'selected' : '' ?>>
                <?= e($record->getTitle()) ?> – <?= e($record->getArtist()) ?>
            </option>
        <?php } ?>
    </select>
    <button type="submit" class="btn btn-outline">Filtrovať</button>
</form>

<?php if (count($reviews) === 0) { ?>
    <p class="card">Zatiaľ tu nie sú žiadne recenzie.</p>
<?php } else { ?>
    <table class="data-table">
        <thead>
        <tr>
            <th>Platňa</th>
            <th>Autor</th>
            <th>Hodnotenie</th>
            <th>Recenzia</th>
            <th>Dátum</th>
            <th>Akcie</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($reviews as $review) { ?>
            <?php $record = $review->getRecord(); ?>
            <tr>
                <td data-label="Platňa">
                    <a href="<?= $link->url('record.detail', ['id' => $record->getId()]) ?>">
                        <strong><?= e($record->getTitle()) ?></strong>
                    </a>
                </td>
                <td data-label="Autor"><?= e($review->getAuthor()) ?></td>
                <td data-label="Hodnotenie"><span class="stars"><?= $review->getStars() ?></span></td>
                <td data-label="Recenzia" class="review-text-cell"><?= e($review->getText()) ?></td>
                <td data-label="Dátum"><?= $review->getFormattedDate() ?></td>
                <td>
                    <div class="table-actions">
                        <a href="<?= $link->url('review.edit', ['id' => $review->getId()]) ?>"
                           class="btn btn-small btn-outline">Upraviť</a>
                        <form method="post" action="<?= $link->url('review.delete') ?>"
                              data-confirm="Naozaj chcete zmazať recenziu od <?= e($review->getAuthor()) ?>?">
                            <input type="hidden" name="id" value="<?= $review->getId() ?>">
                            <button type="submit" class="btn btn-small btn-danger">Zmazať</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
<?php } ?>
