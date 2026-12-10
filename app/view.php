<?php

declare(strict_types=1);

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function renderImage(array $image, string $sizes, bool $priority = false): void
{
    $candidates = [];
    foreach ($image['sources'] ?? [] as $width => $source) {
        $candidates[] = $source . ' ' . $width . 'w';
    }
    ?>
    <img src="<?= e($image['src']) ?>" alt="<?= e($image['alt']) ?>"
         width="<?= e($image['width']) ?>" height="<?= e($image['height']) ?>"
         <?php if ($candidates): ?>srcset="<?= e(implode(', ', $candidates)) ?>" sizes="<?= e($sizes) ?>"<?php endif; ?>
         <?php if ($priority): ?>fetchpriority="high"<?php else: ?>loading="lazy" decoding="async"<?php endif; ?>>
    <?php
}
