<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/ContentRepository.php';
require dirname(__DIR__) . '/app/view.php';

$repository = new PhpContentRepository(dirname(__DIR__) . '/content/site.php');
$site = $repository->getSite();

header('Content-Type: text/html; charset=UTF-8');
require dirname(__DIR__) . '/views/page.php';
