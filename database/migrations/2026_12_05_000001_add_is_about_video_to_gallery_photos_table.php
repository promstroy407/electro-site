<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ролик «Кто мы» на главной: видео из галереи с этой отметкой показывается
 * в блоке «О компании» вместо фото и не попадает в «Реальные фото с объектов».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_photos', function (Blueprint $table): void {
            $table->boolean('is_about_video')->default(false)->after('is_published');
        });
    }

    public function down(): void
    {
        Schema::table('gallery_photos', function (Blueprint $table): void {
            $table->dropColumn('is_about_video');
        });
    }
};
