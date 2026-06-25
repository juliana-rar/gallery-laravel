<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('title_en', 150)->default('');
            $table->string('slug')->nullable();
            $table->date('created_date')->nullable();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()
                ->constrained('gallery_categories')->nullOnDelete();
            $table->string('title', 250);
            $table->string('title_en', 250)->default('');
            $table->string('slug')->nullable();
            $table->string('image');
            $table->text('description')->default('');
            $table->text('description_en')->default('');
            $table->string('technique', 150)->default('');
            $table->string('technique_en', 150)->default('');
            $table->string('paper_size', 100)->default('');
            $table->string('paper_size_en', 100)->default('');
            $table->string('dimensions', 100)->default('');
            $table->string('dimensions_en', 100)->default('');
            $table->string('year', 10)->default('');
            $table->boolean('available')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_public')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamp('created_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('gallery_categories');
    }
};
