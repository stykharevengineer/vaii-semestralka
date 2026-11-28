<?php

/** @var \App\Models\Review $review */
/** @var \App\Models\Record[] $records */
/** @var string[] $errors */
/** @var string $from */
/** @var \Framework\Support\LinkGenerator $link */

$backUrl = $from === 'record' && $review->getRecordId()
    ? $link->url('record.detail', ['id' => $review->getRecordId()])
    : $link->url('review.index');
?>

<div class="form-page">
    <h1><?= $review->getId() ? 'Úprava recenzie' : 'Nová recenzia' ?></h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert">
            <?php foreach ($errors as $error) { ?>
                <div><?= e($error) ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <form method="post" action="<?= $link->url('review.save') ?>" class="card record-form">
        <input type="hidden" name="id" value="<?= $review->getId() ?>">
        <input type="hidden" name="from" value="<?= e($from) ?>">

        <label for="recordId" class="form-label">Platňa</label>
        <select id="recordId" name="recordId" required>
            <option value="">– vyberte platňu –</option>
            <?php foreach ($records as $record) { ?>
                <option value="<?= $record->getId() ?>" <?= $record->getId() === $review->getRecordId() ? 'selected' : '' ?>>
                    <?= e($record->getTitle()) ?> – <?= e($record->getArtist()) ?>
                </option>
            <?php } ?>
        </select>

        <div class="form-row">
            <div>
                <label for="author" class="form-label">Autor</label>
                <input type="text" id="author" name="author" maxlength="50" required
                       value="<?= e($review->getAuthor()) ?>">
            </div>
            <div>
                <label for="rating" class="form-label">Hodnotenie</label>
                <select id="rating" name="rating" required>
                    <option value="">–</option>
                    <?php for ($i = 5; $i >= 1; $i--) { ?>
                        <option value="<?= $i ?>" <?= $i === $review->getRating() ? 'selected' : '' ?>>
                            <?= str_repeat('★', $i) ?> (<?= $i ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <label for="text" class="form-label">Text recenzie</label>
        <textarea id="text" name="text" rows="5" minlength="5" maxlength="1000" required><?= e($review->getText()) ?></textarea>

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">Uložiť</button>
            <a href="<?= $backUrl ?>" class="btn btn-outline">Späť</a>
        </div>
    </form>
</div>
