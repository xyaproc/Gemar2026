<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('quota')->nullable();
            $table->string('status')->default('upcoming'); // upcoming, ongoing, completed
            $table->string('whatsapp_group_link')->nullable();
            $table->float('passing_grade')->default(0.0);
            $table->timestamps();
        });

        Schema::create('batch_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade');
            $table->string('name');
            $table->dateTime('session_date');
            $table->text('description')->nullable();
            $table->float('max_score')->default(100.0);
            $table->timestamps();
        });

        Schema::create('batch_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade');
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->string('registration_status')->default('registered');
            $table->float('total_score')->default(0.0);
            $table->boolean('is_passed')->default(false);
            $table->text('certificate_link')->nullable();
            $table->string('certificate_path')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'member_id']);
        });

        Schema::create('session_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_participant_id')->constrained('batch_participants')->onDelete('cascade');
            $table->foreignId('batch_session_id')->constrained('batch_sessions')->onDelete('cascade');
            $table->float('score')->default(0.0);
            $table->timestamps();

            $table->unique(['batch_participant_id', 'batch_session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_scores');
        Schema::dropIfExists('batch_participants');
        Schema::dropIfExists('batch_sessions');
        Schema::dropIfExists('batches');
    }
};
