<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Служебное письмо владельцу простым текстом: тема и текст готовит скрипт
 * на сервере (сейчас — сторож резервных копий, /opt/rezerv/check.sh).
 */
final class ReportMail extends Mailable
{
    public function __construct(
        public readonly string $reportSubject,
        public readonly string $body,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->reportSubject);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.report', with: ['body' => $this->body]);
    }
}
