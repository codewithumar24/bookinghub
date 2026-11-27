<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AvailabilityOverride extends Model
{
    protected $fillable = ['owner_type', 'owner_id', 'date', 'start_time', 'end_time', 'type', 'note'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }
}
