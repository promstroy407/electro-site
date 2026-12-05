<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ключевые слова услуги для метатега keywords: Яндекс пишет, что он «может влиять
 * на соответствие страницы поисковым запросам». Только добавление колонки — данные не трогаем.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->string('meta_keywords', 255)->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn('meta_keywords');
        });
    }
};
