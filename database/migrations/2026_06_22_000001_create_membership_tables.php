<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('full_name');
            $table->string('phone');
            $table->date('birth_date');
            $table->string('gender'); // Laki-laki / Perempuan
            $table->string('institution');
            $table->string('province');
            $table->string('city_domicile');
            $table->text('proof_link')->nullable();
            $table->string('proof_image')->nullable();
            $table->boolean('is_instagram_followed')->default(false);
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('wa_group_links', function (Blueprint $table) {
            $table->id();
            $table->text('old_link')->nullable();
            $table->text('new_link');
            $table->foreignId('changed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_group_links');
        Schema::dropIfExists('members');
    }
};
