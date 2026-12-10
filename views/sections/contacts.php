<?php $contacts = $site['contacts']; ?>
<section id="contacts" class="section section-dark" aria-labelledby="contacts-title">
    <div class="container contact-grid">
        <div class="contact-lead" data-enter>
            <h2 id="contacts-title" class="eyebrow section-label"><?= e($site['navigation']['contacts']) ?></h2>
            <address>
                <span class="section-title contact-address"><?= e($contacts['address']) ?></span>
                <span class="contact-city"><?= e($contacts['city']) ?></span>
            </address>
            <a class="text-link map-link" href="<?= e($contacts['mapUrl']) ?>">Прокласти маршрут у Google Maps</a>
        </div>
        <div class="contact-info" data-enter>
            <dl class="contact-details">
                <div>
                    <dt class="eyebrow">Графік</dt>
                    <dd><span><?= e($contacts['hoursDays']) ?></span><strong><?= e($contacts['hoursTime']) ?></strong></dd>
                </div>
                <div>
                    <dt class="eyebrow">Телефон</dt>
                    <dd><a class="text-link contact-phone" href="<?= e($contacts['phoneLink']) ?>"><?= e($contacts['phone']) ?></a></dd>
                </div>
            </dl>
            <a class="button button-inverse" href="<?= e($site['booking']['url']) ?>"><?= e($site['booking']['label']) ?></a>
        </div>
    </div>
</section>
