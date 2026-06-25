<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_title', 80)->default('Sigfrid');
            $table->string('favicon')->nullable();
            $table->string('hero_video')->nullable();
            $table->text('hero_text')->default('');
            $table->text('hero_text_en')->default('');
            $table->string('home_logo')->nullable();
            $table->text('bio_text')->default('');
            $table->text('bio_text_en')->default('');
            $table->string('bio_video')->nullable();
            $table->string('bio_photo')->nullable();
            $table->string('nav_blogs', 50)->default('Eportfolios');
            $table->string('nav_blogs_en', 50)->default('');
            $table->string('nav_miscellany', 50)->default('Tips');
            $table->string('nav_miscellany_en', 50)->default('');
            $table->string('nav_gallery', 50)->default('Galería');
            $table->string('nav_gallery_en', 50)->default('');
            $table->string('footer_signature')->nullable();
            $table->string('products_hero_image')->nullable();
            $table->text('products_hero_text')->default('');
            $table->text('products_hero_text_en')->default('');
            $table->string('products_hero2_image')->nullable();
            $table->text('products_hero2_text')->default('');
            $table->text('products_hero2_text_en')->default('');
            $table->string('exhibitions_hero_image')->nullable();
            $table->string('accent_color', 7)->default('#c2a878');
            $table->string('instagram_url')->default('');
            $table->string('tiktok_url')->default('');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
