<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Service extends Model
{
    use BelongsToBusiness, HasFactory, SoftDeletes;

    protected $fillable = [
        'business_id', 'name', 'slug', 'description', 'duration_min', 'price', 'deposit',
        'buffer_before', 'buffer_after', 'max_per_day', 'category', 'image', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service): void {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'service_staff', 'service_id', 'user_id')->withTimestamps();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function resources(): BelongsToMany
    {
        return $this->belongsToMany(Resource::class, 'resource_service');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Total block time on the calendar = buffer_before + duration + buffer_after. */
    public function totalBlockMinutes(): int
    {
        return $this->buffer_before + $this->duration_min + $this->buffer_after;
    }

    public function priceFormatted(): string
    {
        return number_format($this->price / 100, 2);
    }
}
