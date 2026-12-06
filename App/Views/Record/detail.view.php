<?php

/** @var \App\Models\Record $record */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->getRole() === \App\Models\User::ROLE_ADMIN;
$canManage = fn($review) => $isAdmin || ($user->isLoggedIn() && $review->getUserId() === $user->getId());

$reviews = $record->getReviews();
$reviewCount = count($reviews);
$average = $record->getAverageRating();
$countLabel = match (true) {
    $reviewCount === 1 => 'recenzia',
    $reviewCount >= 2 && $reviewCount <= 4 => 'recenzie',
    default => 'recenzií',
};
?>

<nav class="breadcrumb" aria-label="Navigačná cesta">
    <a href="<?= $link->url('record.index') ?>">Katalóg</a> › <span><?= e($record->getTitle()) ?></span>
</nav>

<article class="record">
    <img src="<?= $link->asset('images/cover.svg') ?>" alt="Obal platne <?= e($record->getTitle()) ?>"
         class="record-cover">

    <div class="record-info">
        <h1><?= e($record->getTitle()) ?></h1>
        <span class="record-artist"><?= e($record->getArtist()) ?></span>

        <div class="tags">
            <span class="tag"><?= e($record->getGenre()) ?></span>
            <span class="tag"><?= $record->getReleaseYear() ?></span>
        </div>

        <p class="rating">
            <?php if ($average !== null) { ?>
                <?php $rounded = (int)round($average); ?>
                <span class="stars"><?= str_repeat('★', $rounded) . str_repeat('☆', 5 - $rounded) ?></span>
                <strong><?= number_format($average, 1, ',', '') ?></strong>
            <?php } ?>
            <span class="muted">(<?= $reviewCount ?> <?= $countLabel ?>)</span>
        </p>

        <p><?= nl2br(e($record->getDescription())) ?></p>

        <?php if ($isAdmin) { ?>
            <div class="record-actions">
                <a href="<?= $link->url('record.edit', ['id' => $record->getId()]) ?>" class="btn btn-outline">Upraviť platňu</a>
            </div>
        <?php } ?>
    </div>
</article>

<section class="reviews" id="recenzie">

    <?php if ($user->isLoggedIn()) { ?>
        <form class="review-form card" action="<?= $link->url('review.save') ?>" method="post">
            <h2>Pridať recenziu</h2>
            <input type="hidden" name="recordId" value="<?= $record->getId() ?>">
            <input type="hidden" name="from" value="record">

            <p class="muted">Recenziu pridávate ako <strong><?= e($user->getName()) ?></strong>.</p>

            <fieldset class="rating-input">
                <legend>Hodnotenie</legend>
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <label><input type="radio" name="rating" value="<?= $i ?>" required> <?= $i ?> ★</label>
                <?php } ?>
            </fieldset>

            <label for="review-text" class="form-label">Text recenzie</label>
            <textarea id="review-text" name="text" rows="5" minlength="5" maxlength="1000" required
                      placeholder="Napíšte, čo si o platni myslíte…"></textarea>

            <button type="submit" class="btn btn-primary">Odoslať recenziu</button>
        </form>
    <?php } else { ?>
        <div class="review-form card">
            <h2>Pridať recenziu</h2>
            <p>Recenzie môžu pridávať len prihlásení používatelia.</p>
            <div class="form-buttons">
                <a href="<?= $link->url('auth.login') ?>" class="btn btn-primary">Prihlásiť sa</a>
                <a href="<?= $link->url('auth.register') ?>" class="btn btn-outline">Registrácia</a>
            </div>
        </div>
    <?php } ?>

    <div class="review-list">
        <div class="review-list-head">
            <h2>Recenzie (<?= $reviewCount ?>)</h2>
            <a href="<?= $link->url('review.index', ['recordId' => $record->getId()]) ?>" class="muted">Zobraziť v zozname recenzií</a>
        </div>

        <?php if ($reviewCount === 0) { ?>
            <p class="card">K tejto platni zatiaľ nie je žiadna recenzia. Buďte prvý!</p>
        <?php } ?>

        <?php foreach ($reviews as $review) { ?>
            <article class="review card">
                <header class="review-head">
                    <div>
                        <strong><?= e($review->getAuthor()) ?></strong>
                        <span class="muted">· <?= $review->getFormattedDate() ?></span>
                        <span class="stars"><?= $review->getStars() ?></span>
                    </div>
                    <?php if ($canManage($review)) { ?>
                        <div class="review-actions">
                            <a href="<?= $link->url('review.edit', ['id' => $review->getId(), 'from' => 'record']) ?>"
                               class="btn btn-small btn-outline">Upraviť</a>
                            <form method="post" action="<?= $link->url('review.delete') ?>"
                                  data-confirm="Naozaj chcete zmazať recenziu od <?= e($review->getAuthor()) ?>?">
                                <input type="hidden" name="id" value="<?= $review->getId() ?>">
                                <input type="hidden" name="from" value="record">
                                <button type="submit" class="btn btn-small btn-danger">Zmazať</button>
                            </form>
                        </div>
                    <?php } ?>
                </header>
                <p><?= nl2br(e($review->getText())) ?></p>
            </article>
        <?php } ?>
    </div>

</section>
