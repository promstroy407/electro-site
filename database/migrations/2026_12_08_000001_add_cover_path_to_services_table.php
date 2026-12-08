<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Картинка-фон карточки направления (просьба владельца 08.12.2026: «в каждом
 * квадратике картинка по теме как фон»). Только добавление колонки — данные не трогаем.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->string('cover_path', 255)->nullable()->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn('cover_path');
        });
    }
};
