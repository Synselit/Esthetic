<?php $reviews = $site['reviews']; ?>
<section id="reviews" class="section-reviews container" aria-labelledby="reviews-title">
    <div class="reviews-strip" data-enter>
        <div>
            <h2 id="reviews-title" class="section-title"><?= e($reviews['title']) ?></h2>
            <p class="section-note"><?= e($reviews['description']) ?></p>
        </div>
        <a class="button button-outline" href="<?= e($reviews['url']) ?>"><?= e($reviews['linkLabel']) ?></a>
    </div>
</section>
