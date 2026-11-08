<?php
// Formulár na pridanie aj úpravu platne – spoločný pre akcie add, edit a save (vygenerované pomocou AI)

/** @var \App\Models\Record $record */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="form-page">
    <h1><?= $record->getId() ? 'Úprava platne' : 'Nová platňa' ?></h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert">
            <?php foreach ($errors as $error) { ?>
                <div><?= e($error) ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <form method="post" action="<?= $link->url('record.save') ?>" class="card record-form">
        <!-- Skryté pole id: prázdne = nová platňa, vyplnené = úprava existujúcej -->
        <input type="hidden" name="id" value="<?= $record->getId() ?>">

        <label for="title" class="form-label">Názov platne</label>
        <input type="text" id="title" name="title" maxlength="150" required
               value="<?= e($record->getTitle()) ?>">

        <label for="artist" class="form-label">Interpret</label>
        <input type="text" id="artist" name="artist" maxlength="150" required
               value="<?= e($record->getArtist()) ?>">

        <div class="form-row">
            <div>
                <label for="genre" class="form-label">Žáner</label>
                <input type="text" id="genre" name="genre" maxlength="50" required
                       value="<?= e($record->getGenre()) ?>">
            </div>
            <div>
                <label for="releaseYear" class="form-label">Rok vydania</label>
                <input type="number" id="releaseYear" name="releaseYear" min="1900" max="<?= date('Y') ?>" required
                       value="<?= $record->getReleaseYear() ?>">
            </div>
        </div>

        <label for="description" class="form-label">Popis</label>
        <textarea id="description" name="description" rows="5"><?= e($record->getDescription()) ?></textarea>

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">Uložiť</button>
            <a href="<?= $link->url('record.index') ?>" class="btn btn-outline">Späť</a>
        </div>
    </form>
</div>
