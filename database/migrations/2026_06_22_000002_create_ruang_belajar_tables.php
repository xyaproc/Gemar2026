<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('learning_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('learning_categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('content_type'); // soal, inspirasi, video, dll.
            $table->text('body')->nullable();
            $table->string('file_path')->nullable();
            $table->text('link_url')->nullable();
            $table->string('status')->default('draft'); // draft, published
            $table->timestamp('published_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_contents');
        Schema::dropIfExists('learning_categories');
    }
};
