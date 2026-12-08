<?php

declare(strict_types=1);

use App\Models\Lead;
use App\Services\LeadNotifications\LeadMessageFormatter;
use Illuminate\Support\Facades\URL;

beforeEach(function (): void {
    URL::forceRootUrl('https://www.es12.ru');
});

it('пишет в заявке, с какого сайта она пришла: бот общий у нескольких сайтов', function (): void {
    $lead = Lead::factory()->create();

    $message = app(LeadMessageFormatter::class)->forLead($lead);

    expect($message->body)->toStartWith('Новая заявка №'.$lead->id.' с сайта es12.ru')
        ->and($message->subject)->toStartWith('Новая заявка с es12.ru: ');
});

it('называет сайт и в тестовом уведомлении', function (): void {
    expect(app(LeadMessageFormatter::class)->test()->body)->toContain('с сайта es12.ru');
});
