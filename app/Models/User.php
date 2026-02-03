<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasApiTokens;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'full_name',
        'mobile',
        'active',
        'password',
    ];

    protected static function booted(): void
    {
        static::creating(function ($user) {
            $user->full_name = "{$user->firstname} {$user->lastname}";
        });

        static::updating(function ($user) {
            $user->full_name = "{$user->firstname} {$user->lastname}";
        });
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the OTPs for the user.
     */
    public function otps(): MorphMany
    {
        return $this->morphMany(Otp::class, 'userable');
    }

    /**
     * Get the games created by the user.
     */
    public function games(): HasMany
    {
        return $this->hasMany(Game::class, 'creator_id');
    }

    /**
     * Get the player records for the user.
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }
}
