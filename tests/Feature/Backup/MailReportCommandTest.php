<?php

declare(strict_types=1);

use App\Console\Commands\MailReport;
use App\Mail\ReportMail;
use Illuminate\Support\Facades\Mail;

function reportFile(string $contents): string
{
    $path = tempnam(sys_get_temp_dir(), 'report');
    file_put_contents($path, $contents);

    return $path;
}

beforeEach(function (): void {
    Mail::fake();
});

it('отправляет служебное письмо с темой и текстом', function (): void {
    $this->artisan('mail:report', [
        'subject' => 'Резервные копии: проблема',
        '--to' => 'owner@example.test',
        '--file' => reportFile("С копиями проблема:\n- es12: нет копии \"вчера\"\n"),
    ])->assertSuccessful();

    Mail::assertSent(ReportMail::class, function (ReportMail $mail): bool {
        return $mail->hasTo('owner@example.test')
            && $mail->envelope()->subject === 'Резервные копии: проблема'
            && $mail->body === "С копиями проблема:\n- es12: нет копии \"вчера\"";
    });
});

it('текст письма не экранируется как HTML', function (): void {
    expect((new ReportMail('Тема', 'копия "вчера" & сегодня'))->render())
        ->toContain('копия "вчера" & сегодня');
});

it('не отправляет пустое, слишком длинное и неверно адресованное письмо', function (array $arguments): void {
    $this->artisan('mail:report', $arguments)->assertFailed();

    Mail::assertNothingSent();
})->with([
    'пустой текст' => [['subject' => 'Тема', '--to' => 'owner@example.test', '--file' => reportFile("  \n")]],
    'нет файла' => [['subject' => 'Тема', '--to' => 'owner@example.test', '--file' => '/nonexistent/report.txt']],
    'длиннее 100 КБ' => [['subject' => 'Тема', '--to' => 'owner@example.test', '--file' => reportFile(str_repeat('x', MailReport::MAX_BYTES + 1))]],
    'не почта' => [['subject' => 'Тема', '--to' => 'owner', '--file' => reportFile('текст')]],
    'без почты' => [['subject' => 'Тема', '--file' => reportFile('текст')]],
    'тема длиннее 150' => [['subject' => str_repeat('т', 151), '--to' => 'owner@example.test', '--file' => reportFile('текст')]],
]);
