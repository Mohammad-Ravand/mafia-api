<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Otp extends Model
{
    use HasFactory;
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'userable_type',
        'userable_id',
        'code',
        'sent',
        'mobile',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sent' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function userable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Check if OTP is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if OTP is valid (not sent yet and not expired)
     */
    public function isValid(): bool
    {
        return !$this->sent && !$this->isExpired();
    }

    /**
     * Mark OTP as sent
     */
    public function markAsSent(): bool
    {
        return $this->update(['sent' => true]);
    }
}
