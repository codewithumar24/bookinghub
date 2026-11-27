<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use Billable, HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'avatar',
        'timezone', 'locale', 'two_factor_secret', 'two_factor_enabled', 'two_factor_channel',
    ];

    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',
            'two_factor_secret' => 'encrypted',
        ];
    }

    /* -------------------------------------------------------------------
     | Relationships
     * -----------------------------------------------------------------*/

    /** Businesses this user OWNS (business_owner). */
    public function ownedBusinesses(): HasMany
    {
        return $this->hasMany(Business::class, 'owner_id');
    }

    /** Businesses this user is a STAFF member of. */
    public function staffBusinesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'business_user')
            ->withPivot(['role', 'invited_at', 'accepted_at'])
            ->withTimestamps();
    }

    public function staffProfile(): HasMany
    {
        return $this->hasMany(StaffProfile::class);
    }

    public function bookingsAsCustomer(): HasMany
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    public function bookingsAsStaff(): HasMany
    {
        return $this->hasMany(Booking::class, 'staff_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    /* -------------------------------------------------------------------
     | Helpers
     * -----------------------------------------------------------------*/

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isBusinessOwner(): bool
    {
        return $this->hasRole('business_owner');
    }

    public function isStaff(): bool
    {
        return $this->hasRole('staff');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }

    /** The business this user acts within (owner's first business, or staff link). */
    public function currentBusiness(): ?Business
    {
        if ($this->isBusinessOwner()) {
            return $this->ownedBusinesses()->first();
        }

        if ($this->isStaff()) {
            return $this->staffBusinesses()->first();
        }

        return null;
    }

    public function avatarUrl(): string
    {
        if ($this->avatar) {
            return asset('storage/'.$this->avatar);
        }

        // Deterministic fallback avatar (initials via ui-avatars-style svg generated locally)
        return route('avatar.initials', ['name' => urlencode($this->name)]);
    }

    /** Route notifications for the custom SMS channel to the user's phone. */
    public function routeNotificationForSms(): ?string
    {
        return $this->phone;
    }
}
