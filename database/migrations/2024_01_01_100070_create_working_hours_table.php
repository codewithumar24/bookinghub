<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Polymorphic: owner can be a Business or a User (staff).
        Schema::create('working_hours', function (Blueprint $table) {
            $table->id();
            $table->morphs('owner'); // owner_type, owner_id
            $table->unsignedTinyInteger('day_of_week'); // 0 = Sunday ... 6 = Saturday
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->timestamps();

            $table->index(['owner_type', 'owner_id', 'day_of_week'], 'wh_owner_day_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('working_hours');
    }
};
