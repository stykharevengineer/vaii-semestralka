<?php

/** @var \App\Models\Record[] $records */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->getRole() === \App\Models\User::ROLE_ADMIN;
?>

<div class="page-head">
    <h1>Katalóg platní</h1>
    <?php if ($isAdmin) { ?>
        <a href="<?= $link->url('record.add') ?>" class="btn btn-primary">+ Pridať platňu</a>
    <?php } ?>
</div>

<?php if (count($records) === 0) { ?>
    <p class="card">V katalógu zatiaľ nie sú žiadne platne.</p>
<?php } else { ?>
    <div class="catalog-toolbar card" id="catalog-toolbar">
        <div class="toolbar-field toolbar-search">
            <label for="catalog-search" class="form-label">Hľadať</label>
            <input type="search" id="catalog-search" placeholder="Názov alebo interpret…" autocomplete="off">
        </div>
        <div class="toolbar-field">
            <label for="catalog-genre" class="form-label">Žáner</label>
            <select id="catalog-genre">
                <option value="">Všetky žánre</option>
            </select>
        </div>
        <div class="toolbar-field">
            <label for="catalog-sort" class="form-label">Zoradiť</label>
            <select id="catalog-sort">
                <option value="title-asc">Názov A → Z</option>
                <option value="title-desc">Názov Z → A</option>
                <option value="artist-asc">Interpret A → Z</option>
                <option value="year-desc">Najnovšie</option>
                <option value="year-asc">Najstaršie</option>
                <option value="reviews-desc">Najviac recenzií</option>
            </select>
        </div>
        <button type="button" id="catalog-reset" class="btn btn-outline">Zrušiť filtre</button>
        <p id="catalog-count" class="muted catalog-count" aria-live="polite"></p>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="catalog-table">
            <thead>
            <tr>
                <th>Názov</th>
                <th>Interpret</th>
                <th>Žáner</th>
                <th>Rok</th>
                <th>Recenzie</th>
                <?php if ($isAdmin) { ?>
                    <th>Akcie</th>
                <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($records as $record) { ?>
                <?php $reviewCount = count($record->getReviews()); ?>
                <tr data-title="<?= e($record->getTitle()) ?>"
                    data-artist="<?= e($record->getArtist()) ?>"
                    data-genre="<?= e($record->getGenre()) ?>"
                    data-year="<?= $record->getReleaseYear() ?>"
                    data-reviews="<?= $reviewCount ?>">
                    <td data-label="Názov">
                        <a href="<?= $link->url('record.detail', ['id' => $record->getId()]) ?>">
                            <strong data-field="title"><?= e($record->getTitle()) ?></strong>
                        </a>
                    </td>
                    <td data-label="Interpret"><span data-field="artist"><?= e($record->getArtist()) ?></span></td>
                    <td data-label="Žáner"><?= e($record->getGenre()) ?></td>
                    <td data-label="Rok"><?= $record->getReleaseYear() ?></td>
                    <td data-label="Recenzie">
                        <a href="<?= $link->url('review.index', ['recordId' => $record->getId()]) ?>">
                            <?= $reviewCount ?>
                        </a>
                    </td>
                    <?php if ($isAdmin) { ?>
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
                    <?php } ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
