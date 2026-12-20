<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Audience;
use App\Services\ArticleCatalog;
use App\Services\GalleryCatalog;
use App\Services\ProjectCatalog;
use App\Services\ServiceCatalog;
use Illuminate\Contracts\View\View;

/**
 * Раздел «Для дома» — электрика в квартире и частном доме (решение
 * владельца 18.11: частникам раздел на этом сайте, не отдельный сайт).
 * Услуги в форме — «для дома» и общие, статьи — все, кроме статей для компаний.
 */
final readonly class ForHomeController
{
    private const PHOTOS = 9;

    private const PROJECTS = 3;

    /** Объекты раздела — те, где была услуга «Электромонтаж в квартире и доме». */
    private const HOME_SERVICE = 'elektromontazh-v-kvartire-i-dome';

    public function __construct(
        private ServiceCatalog $catalog,
        private ArticleCatalog $articles,
        private GalleryCatalog $gallery,
        private ProjectCatalog $projects,
    ) {}

    public function __invoke(): View
    {
        $homeService = $this->catalog->findPublished(self::HOME_SERVICE);

        return view('for-home', [
            'projects' => $homeService === null ? collect() : $this->projects->list($homeService, self::PROJECTS),
            'directions' => $this->catalog->directions(Audience::Home),
            'articles' => $this->articles->forHome(limit: 3),
            // Примеры работ — фото квартир и домов (в админке «Для кого: для дома»).
            'photos' => $this->gallery->stills($this->gallery->photos(audience: Audience::Home), self::PHOTOS),
        ]);
    }
}
