<?php $gallery = $site['gallery']; ?>
<section id="gallery" class="section section-gallery" aria-labelledby="gallery-title">
    <div class="container">
        <div class="gallery-heading" data-enter>
            <h2 id="gallery-title" class="section-title"><?= e($gallery['title']) ?></h2>
            <p class="section-note"><?= e($gallery['note']) ?></p>
        </div>
        <div class="gallery-grid">
            <?php foreach ($gallery['items'] as $index => $work): ?>
                <figure data-enter>
                    <a class="gallery-link media-frame" href="<?= e($work['image']['fullSrc'] ?? $work['image']['src']) ?>"
                       data-gallery-title="<?= e($work['title']) ?>" aria-label="Збільшити фото «<?= e($work['title']) ?>»">
                        <?php renderImage($work['image'], $index === 0 ? '(max-width: 47.99rem) 90vw, 48vw' : '(max-width: 47.99rem) 45vw, 23vw'); ?>
                        <span class="gallery-expand" aria-hidden="true">+</span>
                    </a>
                    <figcaption><?= e($work['title']) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
    <dialog class="gallery-dialog" aria-label="Повноекранна галерея">
        <div class="dialog-inner">
            <div class="dialog-top">
                <p class="eyebrow">Галерея</p>
                <button class="dialog-close dialog-control" type="button" autofocus>Закрити</button>
            </div>
            <div class="dialog-stage"><img alt=""></div>
            <div class="dialog-footer">
                <button class="dialog-prev dialog-control" type="button">Попереднє</button>
                <p class="dialog-caption" aria-live="polite"><span class="dialog-title"></span><span class="dialog-position"></span></p>
                <button class="dialog-next dialog-control" type="button">Наступне</button>
            </div>
        </div>
    </dialog>
</section>
