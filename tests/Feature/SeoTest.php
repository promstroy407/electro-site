<?php

declare(strict_types=1);

use App\Models\Project;
use App\Models\Service;

it('отдаёт robots.txt со ссылкой на карту сайта и закрытой админкой', function (): void {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: http://localhost/sitemap.xml');
});

it('перечисляет в карте сайта разделы, опубликованные услуги, статьи и объекты', function (): void {
    $direction = Service::factory()->create(['slug' => 'videonablyudenie']);
    Service::factory()->childOf($direction)->create(['slug' => 'kamery-dlya-doma']);
    Service::factory()->unpublished()->create(['slug' => 'chernovik']);
    Project::factory()->create(['slug' => 'sklad']);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<loc>http://localhost</loc>', escape: false)
        ->assertSee('<loc>http://localhost/foto</loc>', escape: false)
        ->assertSee('/uslugi/videonablyudenie', escape: false)
        ->assertSee('/uslugi/kamery-dlya-doma', escape: false)
        ->assertSee('/stati/kak-vybrat-kabel', escape: false)
        ->assertSee('/obekty/sklad', escape: false)
        ->assertDontSee('chernovik', escape: false);
});

it('кладёт файл подтверждения прав для Яндекс Вебмастера', function (): void {
    expect(file_get_contents(public_path('yandex_55b781fe79bf44fc.html')))->toContain('Verification: 55b781fe79bf44fc');
});

it('кладёт файл подтверждения прав на сайт для справочника ЖСправ', function (): void {
    expect(file_get_contents(public_path('9d741e8e3a8b24885b96687c2f77a48b0e51d3d0.html')))
        ->toContain('800cf3c3b51667db820cf9b0dfbaa9175644c823');
});

it('выводит ключевые слова услуги в метатег keywords, а без них тега нет', function (): void {
    Service::factory()->create(['slug' => 's-klyuchami', 'meta_keywords' => 'троллейный шинопровод, замена троллеев']);
    Service::factory()->create(['slug' => 'bez-klyuchey', 'meta_keywords' => null]);

    $this->get('/uslugi/s-klyuchami')
        ->assertOk()
        ->assertSee('<meta name="keywords" content="троллейный шинопровод, замена троллеев">', escape: false);
    $this->get('/uslugi/bez-klyuchey')
        ->assertOk()
        ->assertDontSee('name="keywords"', escape: false);
});

it('выводит ключевые слова статьи из её файла', function (): void {
    $this->get('/stati/kak-vybrat-kabel')
        ->assertOk()
        ->assertSee('<meta name="keywords" content="кабель для проводки в квартире,', escape: false);
});

it('указывает главный адрес страницы без меток в ссылке', function (): void {
    $this->get('/ceny?utm_source=vk&utm_campaign=test')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="http://localhost/ceny">', escape: false);

    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="http://localhost">', escape: false);
});
