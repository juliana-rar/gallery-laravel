<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200)->default('');
            $table->string('title_en', 200)->default('');
            $table->string('subtitle', 300)->default('');
            $table->string('subtitle_en', 300)->default('');
            $table->string('image');
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_photos');
    }
};
