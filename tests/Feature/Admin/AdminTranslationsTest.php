<?php

declare(strict_types=1);

use App\Models\User;

// 04.12.2026: в русском переводе Filament 5.11 не хватало подписей, и в
// админке вместо текста были видны ключи вроде filament-panels::layout...
it('в админке нет непереведённых ключей Filament', function (string $page): void {
    $html = $this->actingAs(User::factory()->admin()->create())->get($page)->assertOk()->getContent();

    expect($html)->not->toMatch('/filament-(panels|tables|forms|schemas)::[a-z]/');
})->with(['/admin', '/admin/services', '/admin/services/create', '/admin/projects/create']);
