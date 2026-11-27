<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->string('gateway');                       // stripe|paypal|razorpay|manual
            $table->string('gateway_ref')->nullable()->index(); // idempotency key from provider
            $table->unsignedInteger('amount');               // minor units
            $table->string('currency', 3)->default('USD');
            $table->string('status')->default('pending');    // pending|paid|failed|refunded
            $table->string('type')->default('payment');      // payment|deposit|refund
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'status']);
            $table->unique(['gateway', 'gateway_ref']);       // idempotent webhooks
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
