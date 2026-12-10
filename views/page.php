<?php
$seo = $site['seo'];
$sections = ['hero', 'about', 'services', 'team', 'gallery', 'reviews', 'contacts'];
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f3f2ef">
    <title><?= e($seo['title']) ?></title>
    <meta name="description" content="<?= e($seo['description']) ?>">
    <meta name="robots" content="<?= $seo['indexable'] ? 'index, follow' : 'noindex, follow' ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="uk_UA">
    <meta property="og:title" content="<?= e($seo['title']) ?>">
    <meta property="og:description" content="<?= e($seo['description']) ?>">
    <?php if ($seo['canonical']): ?>
        <link rel="canonical" href="<?= e($seo['canonical']) ?>">
        <meta property="og:url" content="<?= e($seo['canonical']) ?>">
        <meta property="og:image" content="<?= e(rtrim($seo['canonical'], '/') . '/' . ($site['hero']['image']['fullSrc'] ?? $site['hero']['image']['src'])) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <link rel="stylesheet" href="assets/site.css">
    <script src="assets/site.js" defer></script>
</head>
<body id="top">
<a class="skip-link" href="#main">До основного вмісту</a>
<?php require __DIR__ . '/header.php'; ?>
<main id="main" tabindex="-1">
    <?php foreach ($sections as $section) {
        require __DIR__ . '/sections/' . $section . '.php';
    } ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<aside class="mobile-booking" aria-label="Онлайн-запис">
    <a class="button button-primary" href="<?= e($site['booking']['url']) ?>" aria-label="<?= e($site['booking']['label']) ?>"><span><?= e($site['booking']['onlineLabel']) ?></span><span><?= e($site['booking']['provider']) ?></span></a>
</aside>
</body>
</html>
