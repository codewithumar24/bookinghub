<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();       // human-friendly code e.g. BH-8F3A2K
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('resource_id')->nullable()->constrained('resources')->nullOnDelete();

            // Guest details (when customer_id is null)
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();
            $table->string('guest_phone')->nullable();

            $table->dateTime('starts_at');               // stored UTC
            $table->dateTime('ends_at');                 // stored UTC
            $table->string('status')->default('pending'); // pending|confirmed|completed|cancelled|no_show
            $table->unsignedInteger('price')->default(0); // minor units
            $table->unsignedInteger('deposit_paid')->default(0);
            $table->boolean('is_paid')->default(false);
            $table->text('notes')->nullable();
            $table->string('source')->default('public');  // public | dashboard | api
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('reminded_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['business_id', 'starts_at']);
            $table->index(['staff_id', 'starts_at']);
            $table->index(['status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
