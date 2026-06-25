<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('miscellany_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('title_en', 150)->default('');
            $table->string('slug')->nullable();
            $table->date('created_date')->nullable();
        });

        Schema::create('miscellanies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('miscellany_categories')->cascadeOnDelete();
            $table->string('title', 250);
            $table->string('title_en', 250)->default('');
            $table->string('slug')->nullable();
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->text('description')->default('');
            $table->text('description_en')->default('');
            $table->unsignedInteger('order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('miscellanies');
        Schema::dropIfExists('miscellany_categories');
    }
};
