<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

final class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
        'is_verified',
        'is_pro',
        'pro_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_verified' => 'boolean',
            'is_pro' => 'boolean',
            'pro_expires_at' => 'datetime',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function nutritionist(): HasOne
    {
        return $this->hasOne(Nutritionist::class);
    }

    public function userProtocols(): HasMany
    {
        return $this->hasMany(UserProtocol::class);
    }

    public function isNutritionist(): bool
    {
        return $this->role === UserRole::NUTRITIONIST;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isManager(): bool
    {
        return $this->role === UserRole::MANAGER;
    }

    public function isPro(): bool
    {
        if (!$this->is_pro) {
            return false;
        }

        // Проверка срока действия подписки
        if ($this->pro_expires_at && $this->pro_expires_at->isPast()) {
            return false;
        }

        return true;
    }

    public function hasActiveProSubscription(): bool
    {
        return $this->isPro();
    }

    public function hasIncompleteProfile(): bool
    {
        // Проверяем наличие профиля
        if (!$this->profile) {
            return true;
        }

        // Проверяем обязательные поля профиля
        return !$this->profile->age 
            || !$this->profile->height 
            || !$this->profile->weight 
            || !$this->profile->goals;
    }
}

