<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('followed_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('followed_by_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('muted')->default(false);
            $table->timestamp('created_date')->nullable();
        });

        Schema::create('exhibitions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('title_en', 200)->default('');
            $table->string('location', 200)->default('');
            $table->string('location_en', 200)->default('');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('description')->default('');
            $table->text('description_en')->default('');
            $table->string('url')->default('');
            $table->timestamp('created_date')->nullable();
        });

        Schema::create('bio_photos', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('caption', 200)->default('');
            $table->string('caption_en', 200)->default('');
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
        Schema::dropIfExists('exhibitions');
        Schema::dropIfExists('bio_photos');
    }
};
