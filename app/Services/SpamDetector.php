<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Рекламный спам через форму заявки: сообщение со ссылкой и без единой
 * русской буквы. Наши клиенты пишут по-русски; такие заявки сохраняются
 * закрытыми, без уведомлений — их можно посмотреть в админке.
 */
final readonly class SpamDetector
{
    public const NOTE = 'Автоматически: похоже на спам — сообщение со ссылкой и без русских букв. Уведомления не отправлялись.';

    public function isSpam(LeadSubmission $submission): bool
    {
        $message = $submission->message ?? '';

        if (preg_match('~https?://|www\.~iu', $message) !== 1) {
            return false;
        }

        $text = implode(' ', array_filter([
            $submission->name,
            $message,
            $submission->organization,
            $submission->facility,
        ]));

        return preg_match('/\p{Cyrillic}/u', $text) !== 1;
    }
}
