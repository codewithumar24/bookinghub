<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'stripe_price_id', 'price', 'currency',
        'interval', 'features', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['features' => 'array', 'is_active' => 'boolean'];
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function feature(string $key, mixed $default = null): mixed
    {
        return $this->features[$key] ?? $default;
    }

    public function priceFormatted(): string
    {
        return $this->price === 0 ? 'Free' : number_format($this->price / 100, 0);
    }
}
