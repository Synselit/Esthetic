<?php

declare(strict_types=1);

interface ContentRepository
{
    public function getSite(): array;
}

final class PhpContentRepository implements ContentRepository
{
    public function __construct(private readonly string $path)
    {
    }

    public function getSite(): array
    {
        return require $this->path;
    }
}
