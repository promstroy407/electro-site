<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Картинки-фоны карточек направлений: папка uslugi на диске public.
 */
final readonly class ServiceCovers
{
    public const DISK = PublicFiles::DISK;

    public const DIRECTORY = 'uslugi';

    public function __construct(
        private PublicFiles $files,
    ) {}

    public function url(string $path): string
    {
        return $this->files->url($path);
    }

    public function delete(?string $path): void
    {
        if ($path !== null) {
            $this->files->deleteWithin(self::DIRECTORY, [$path]);
        }
    }
}
