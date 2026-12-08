<?php

declare(strict_types=1);

use App\Filament\Resources\GalleryPhotos\Pages\EditGalleryPhoto;
use App\Models\GalleryPhoto;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('показывает ролик «Кто мы» на главной с подписью про ИИ вместо фото', function (): void {
    $video = GalleryPhoto::factory()->aboutVideo()->create(['caption' => 'Кто мы — ЭлектроСтрой']);

    $this->get('/')
        ->assertOk()
        ->assertSee($video->path, false)
        ->assertSee('Видео создано с помощью ИИ')
        ->assertSee('autoplay muted loop playsinline', false)
        ->assertSee('Включить звук')
        ->assertDontSee('img/about.jpg', false);
});

it('без ролика оставляет на главной фото щита', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('img/about.jpg', false)
        ->assertDontSee('Видео создано с помощью ИИ');
});

it('не показывает ролик «Кто мы» среди фото с объектов', function (): void {
    GalleryPhoto::factory()->aboutVideo()->create(['caption' => 'Ролик о компании']);
    GalleryPhoto::factory()->create(['caption' => 'Щитовая цеха']);

    $this->get('/foto')->assertOk()->assertSee('Щитовая цеха')->assertDontSee('Ролик о компании');
});

it('не берёт в «Кто мы» фото и скрытые ролики', function (): void {
    GalleryPhoto::factory()->create(['is_about_video' => true, 'caption' => 'Это фото, не видео']);
    GalleryPhoto::factory()->aboutVideo()->unpublished()->create();

    $this->get('/')->assertOk()->assertDontSee('Видео создано с помощью ИИ');
});

it('редактор отмечает видео как ролик «Кто мы» в админке', function (): void {
    Storage::fake('public');
    Storage::disk('public')->put('gallery/kto-my.mp4', 'v');
    $this->actingAs(User::factory()->editor()->create());
    $video = GalleryPhoto::factory()->create(['path' => 'gallery/kto-my.mp4']);

    Livewire::test(EditGalleryPhoto::class, ['record' => $video->getRouteKey()])
        ->fillForm(['is_about_video' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($video->refresh()->is_about_video)->toBeTrue();
});
