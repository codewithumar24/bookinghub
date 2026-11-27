<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WorkingHour extends Model
{
    protected $fillable = ['owner_type', 'owner_id', 'day_of_week', 'start_time', 'end_time', 'is_closed'];

    protected function casts(): array
    {
        return ['is_closed' => 'boolean'];
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }
}
