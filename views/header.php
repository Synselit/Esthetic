<header class="site-header">
    <div class="container header-inner">
        <a href="#top" class="wordmark" aria-label="ESTHETIC — на початок"><?= e($site['brand']) ?><span aria-hidden="true">.</span></a>
        <button class="menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false" hidden>
            <span>Меню</span><span class="menu-icon" aria-hidden="true"></span>
        </button>
        <nav id="site-nav" class="site-nav" aria-label="Головна навігація">
            <?php foreach ($site['navigation'] as $id => $label): ?>
                <a href="#<?= e($id) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="button button-outline nav-book" href="<?= e($site['booking']['url']) ?>"><?= e($site['booking']['label']) ?></a>
    </div>
</header>
