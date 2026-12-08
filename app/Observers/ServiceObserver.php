<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Service;
use App\Services\ServiceCovers;

/**
 * Не оставлять на диске картинку карточки, которую заменили или убрали
 * вместе с услугой.
 */
final readonly class ServiceObserver
{
    public function __construct(
        private ServiceCovers $covers,
    ) {}

    public function updated(Service $service): void
    {
        if (! $service->wasChanged('cover_path')) {
            return;
        }

        $before = $service->getOriginal('cover_path');
        $this->covers->delete(is_string($before) ? $before : null);
    }

    public function deleted(Service $service): void
    {
        $this->covers->delete($service->cover_path);
    }
}
