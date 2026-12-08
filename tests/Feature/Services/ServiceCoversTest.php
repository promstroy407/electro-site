<?php

declare(strict_types=1);

use App\Models\Service;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
});

it('показывает фото направления фоном карточки', function (): void {
    Service::factory()->create(['title' => 'Видеонаблюдение', 'cover_path' => 'uslugi/kamery.jpg']);

    $this->get('/uslugi')
        ->assertOk()
        ->assertSee('svc--photo', escape: false)
        ->assertSee('/storage/uslugi/kamery.jpg', escape: false);
});

it('без фото рисует обычную карточку', function (): void {
    Service::factory()->create(['title' => 'Видеонаблюдение']);

    $this->get('/uslugi')->assertOk()->assertDontSee('svc--photo', escape: false);
});

it('удаляет с диска заменённое фото и не трогает новое', function (): void {
    Storage::disk('public')->put('uslugi/old.jpg', 'a');
    Storage::disk('public')->put('uslugi/new.jpg', 'b');
    $service = Service::factory()->create(['cover_path' => 'uslugi/old.jpg']);

    $service->update(['cover_path' => 'uslugi/new.jpg']);

    Storage::disk('public')->assertMissing('uslugi/old.jpg');
    Storage::disk('public')->assertExists('uslugi/new.jpg');
});

it('удаляет фото, когда его убрали, и вместе с услугой', function (): void {
    Storage::disk('public')->put('uslugi/a.jpg', 'a');
    Storage::disk('public')->put('uslugi/b.jpg', 'b');
    $first = Service::factory()->create(['cover_path' => 'uslugi/a.jpg']);
    $second = Service::factory()->create(['cover_path' => 'uslugi/b.jpg']);

    $first->update(['cover_path' => null]);
    $second->delete();

    Storage::disk('public')->assertMissing('uslugi/a.jpg');
    Storage::disk('public')->assertMissing('uslugi/b.jpg');
});

it('не удаляет файлы вне папки картинок услуг', function (): void {
    Storage::disk('public')->put('portfolio/chuzhoe.jpg', 'x');
    $service = Service::factory()->create(['cover_path' => 'portfolio/chuzhoe.jpg']);

    $service->delete();

    Storage::disk('public')->assertExists('portfolio/chuzhoe.jpg');
});
