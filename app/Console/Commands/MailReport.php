<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Mail\ReportMail;
use Illuminate\Console\Command;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Contracts\Validation\Factory as Validation;
use Throwable;

/**
 * Служебное письмо владельцу от скриптов сервера. Текст — на стандартном
 * входе: `… | php artisan mail:report "Тема" --to=почта`.
 * Пользуется сторож резервных копий (репозиторий promstroy407/rezerv).
 */
final class MailReport extends Command
{
    /** Отчёт — несколько строк; больше — значит, на вход попало что-то не то. */
    public const MAX_BYTES = 100 * 1024;

    protected $signature = 'mail:report
        {subject : Тема письма}
        {--to= : Почта, куда отправить}
        {--file=- : Файл с текстом, «-» — со стандартного входа}';

    protected $description = 'Отправить владельцу служебное письмо (текст — со стандартного входа)';

    public function __construct(
        private readonly Mailer $mailer,
        private readonly Validation $validation,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $path = (string) $this->option('file');
        $body = @file_get_contents($path === '-' ? 'php://stdin' : $path, length: self::MAX_BYTES + 1);

        $input = [
            'to' => (string) $this->option('to'),
            'subject' => (string) $this->argument('subject'),
            'body' => $body === false ? '' : trim($body),
        ];

        $validator = $this->validation->make($input, [
            'to' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:'.self::MAX_BYTES],
        ], [
            'body.required' => 'Текст письма пустой или не прочитался.',
            'body.max' => 'Текст письма длиннее 100 КБ.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        try {
            $this->mailer->to($input['to'])->send(new ReportMail($input['subject'], $input['body']));
        } catch (Throwable $exception) {
            $this->error('Почта не отправилась: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Письмо отправлено на '.$input['to'].'.');

        return self::SUCCESS;
    }
}
