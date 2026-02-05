<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    use Notifiable, TwoFactorAuthenticatable;

    protected $fillable = [
        'user_name',
        'password',
        'is_active',
        'is_superadmin',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_superadmin' => 'boolean',
        'password' => 'hashed',
    ];

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // 1:1 Profile
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    // M:N Contacts
    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class)->withTimestamps()->withPivot('is_primary');
    }

    // Convenience method for superadmin
    public function isSuperAdmin(): bool
    {
        return $this->is_superadmin;
    }
}
