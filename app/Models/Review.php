<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use BelongsToBusiness, HasFactory;

    protected $fillable = [
        'business_id', 'booking_id', 'customer_id', 'rating', 'body', 'reply', 'is_approved', 'is_flagged',
    ];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean', 'is_flagged' => 'boolean'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
