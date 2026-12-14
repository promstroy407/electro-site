<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\Encrypter;

/**
 * Отметка времени, когда посетителю показали форму заявки.
 * Человек заполняет форму дольше нескольких секунд, робот — мгновенно.
 * Время зашифровано ключом приложения, поэтому робот не подделает его.
 */
final readonly class FormTimer
{
    /** Быстрее этого форму заполняет только робот. */
    public const MIN_SECONDS = 3;

    public function __construct(private Encrypter $encrypter) {}

    public function issue(): string
    {
        return $this->issueAt(now()->getTimestamp());
    }

    public function issueAt(int $timestamp): string
    {
        return $this->encrypter->encryptString((string) $timestamp);
    }

    /** Сколько секунд прошло с показа формы; null — отметка поддельная или испорчена. */
    public function secondsSince(string $token): ?int
    {
        try {
            $issued = $this->encrypter->decryptString($token);
        } catch (DecryptException) {
            return null;
        }

        if (! ctype_digit($issued)) {
            return null;
        }

        return now()->getTimestamp() - (int) $issued;
    }

    public function isTooFast(int $seconds): bool
    {
        return $seconds < self::MIN_SECONDS;
    }
}
