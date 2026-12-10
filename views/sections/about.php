<?php $about = $site['about']; ?>
<section id="about" class="section section-about" aria-labelledby="about-title">
    <div class="container about-grid">
        <div class="about-copy" data-enter>
            <p class="eyebrow section-label"><?= e($about['label']) ?></p>
            <h2 id="about-title" class="section-title"><?= e($about['title']) ?></h2>
            <p class="section-description"><?= e($about['description']) ?></p>
        </div>
        <figure class="about-figure" data-enter>
            <div class="media-frame about-media">
                <?php renderImage($about['image'], '(max-width: 47.99rem) calc(100vw - 2.25rem), (max-width: 105rem) 53vw, 885px'); ?>
            </div>
            <?php if (!empty($about['image']['caption'])): ?>
                <figcaption class="image-caption"><?= e($about['image']['caption']) ?></figcaption>
            <?php endif; ?>
        </figure>
    </div>
</section>
