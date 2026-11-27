<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use BelongsToBusiness, HasFactory, SoftDeletes;

    protected $fillable = [
        'reference', 'business_id', 'customer_id', 'service_id', 'staff_id', 'resource_id',
        'guest_name', 'guest_email', 'guest_phone', 'starts_at', 'ends_at', 'status',
        'price', 'deposit_paid', 'is_paid', 'notes', 'source', 'cancellation_reason', 'reminded_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'reminded_at' => 'datetime',
            'is_paid' => 'boolean',
        ];
    }

    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled', 'no_show'];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            if (empty($booking->reference)) {
                $booking->reference = 'BH-'.strtoupper(Str::random(6));
            }
        });
    }

    /* Relationships ---------------------------------------------------- */

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /* Helpers ---------------------------------------------------------- */

    public function customerName(): string
    {
        return $this->customer?->name ?? $this->guest_name ?? 'Guest';
    }

    public function customerEmail(): ?string
    {
        return $this->customer?->email ?? $this->guest_email;
    }

    public function customerPhone(): ?string
    {
        return $this->customer?->phone ?? $this->guest_phone;
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed'], true)
            && $this->starts_at->isFuture();
    }

    public function canBeReviewed(): bool
    {
        return $this->status === 'completed' && ! $this->review()->exists();
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now())
            ->whereIn('status', ['pending', 'confirmed']);
    }
}
