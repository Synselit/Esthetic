<?php $team = $site['team']; ?>
<section id="team" class="section container team-layout" aria-labelledby="team-title">
    <div class="section-lead team-lead" data-enter>
        <h2 id="team-title" class="section-title"><?= e($team['title']) ?></h2>
        <p class="section-note"><?= e($team['note']) ?></p>
    </div>
    <div class="team-grid">
        <?php foreach ($team['items'] as $member): ?>
            <figure data-enter>
                <div class="media-frame team-media">
                    <?php renderImage($member['image'], '(max-width: 47.99rem) 45vw, (max-width: 105rem) 33vw, 550px'); ?>
                </div>
                <figcaption class="team-caption">
                    <h3><?= e($member['title']) ?></h3>
                    <p><?= e($member['detail']) ?></p>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
