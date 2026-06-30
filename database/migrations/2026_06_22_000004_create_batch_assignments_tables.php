<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->dateTime('due_date')->nullable();
            $table->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_assignment_id')->constrained('batch_assignments')->onDelete('cascade');
            $table->foreignId('batch_participant_id')->constrained('batch_participants')->onDelete('cascade');
            $table->text('submitted_text')->nullable();
            $table->string('submitted_link')->nullable();
            $table->string('submitted_file')->nullable();
            $table->float('score')->nullable();
            $table->text('feedback')->nullable();
            $table->string('status')->default('submitted'); // submitted, graded
            $table->timestamps();

            $table->unique(['batch_assignment_id', 'batch_participant_id'], 'assignment_participant_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('batch_assignments');
    }
};
