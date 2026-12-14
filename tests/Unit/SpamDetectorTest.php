<?php

declare(strict_types=1);

use App\Services\LeadSubmission;
use App\Services\SpamDetector;

function spamSubmission(string $name, ?string $message, ?string $organization = null): LeadSubmission
{
    return new LeadSubmission(
        name: $name,
        phone: '+79170001122',
        email: null,
        message: $message,
        serviceId: null,
        sourceUrl: null,
        organization: $organization,
    );
}

it('распознаёт рекламу со ссылкой без русских букв', function (string $name, ?string $message, ?string $organization, bool $spam): void {
    expect((new SpamDetector)->isSpam(spamSubmission($name, $message, $organization)))->toBe($spam);
})->with([
    'реклама по-английски со ссылкой' => ['RobertToito', 'Check out the store: https://accbulk.com', 'RobertToito', true],
    'ссылка через www' => ['John', 'Visit www.example.com now', null, true],
    'русское имя, английская ссылка' => ['Иван', 'See https://example.com', null, false],
    'русский текст со ссылкой' => ['Ivan', 'Проект: https://disk.yandex.ru/d/1', null, false],
    'английский текст без ссылки' => ['John', 'Need CCTV for a warehouse', null, false],
    'пустое сообщение' => ['John', null, null, false],
    'русская организация' => ['John', 'https://example.com', 'ООО Ромашка', false],
]);
