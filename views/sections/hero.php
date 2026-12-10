<?php $hero = $site['hero']; ?>
<section class="hero container" aria-labelledby="hero-title">
    <div class="hero-masthead">
        <p class="eyebrow hero-location"><?= e($hero['location']) ?></p>
        <p class="hero-demo"><?= e($site['demoLabel']) ?></p>
    </div>
    <h1 id="hero-title" class="hero-title"><?= e($site['brand']) ?><span aria-hidden="true">.</span></h1>
    <div class="hero-grid">
        <figure class="hero-figure">
            <div class="media-frame hero-media">
                <?php renderImage($hero['image'], '(max-width: 47.99rem) calc(100vw - 2.25rem), (max-width: 105rem) 60vw, 995px', true); ?>
            </div>
            <?php if (!empty($hero['image']['caption'])): ?>
                <figcaption class="image-caption"><?= e($hero['image']['caption']) ?></figcaption>
            <?php endif; ?>
        </figure>
        <div class="hero-copy">
            <p class="hero-headline"><?= e($hero['headline']) ?> <em><?= e($hero['headlineEmphasis']) ?></em></p>
            <p class="hero-description"><?= e($hero['description']) ?></p>
            <div class="hero-actions">
                <a class="button button-primary" href="<?= e($site['booking']['url']) ?>"><?= e($site['booking']['label']) ?></a>
                <a class="text-link" href="#services"><?= e($site['services']['title']) ?></a>
            </div>
        </div>
    </div>
</section>
