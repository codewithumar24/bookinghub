<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_overrides', function (Blueprint $table) {
            $table->id();
            $table->morphs('owner'); // Business or staff User
            $table->date('date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('type')->default('block'); // block | extra | holiday
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['owner_type', 'owner_id', 'date'], 'ao_owner_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability_overrides');
    }
};
