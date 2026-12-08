<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Город и год объекта — необязательные (решение владельца 08.12.2026: у старых
 * объектов их не пишем, у новых — пишем). Данные не меняются; проверка года
 * 2000–2100 остаётся и пропускает пустое значение.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->string('city', 100)->nullable()->change();
            $table->smallInteger('year')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->string('city', 100)->nullable(false)->change();
            $table->smallInteger('year')->nullable(false)->change();
        });
    }
};
