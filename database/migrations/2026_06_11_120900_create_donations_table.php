<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->nullable()->constrained('donation_campaigns')->onDelete('set null');
            $table->string('contributor_name')->default('Anonim');
            $table->string('contributor_email')->nullable();
            $table->string('contributor_phone')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('payment_method')->default('bank_transfer'); // bank_transfer, qris
            $table->string('bank_name')->nullable();
            $table->string('proof_of_payment')->nullable(); // Upload path
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
