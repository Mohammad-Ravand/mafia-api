<?php

namespace App\Models;

use App\Enums\GameStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'scenario_id',
        'creator_id',
        'name',
        'status',
        'code',
        'turn_time',
        'player_count',
        'citizen_count',
        'mafia_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => GameStatus::class,
        'turn_time' => 'integer',
        'player_count' => 'integer',
        'citizen_count' => 'integer',
        'mafia_count' => 'integer',
    ];

    /**
     * Game status constants
     */
    const STATUS_WAITING = 1;

    const STATUS_PROCESSING = 2;

    const STATUS_ENDED = 3;

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_WAITING => 'Waiting',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_ENDED => 'Ended',
            default => 'Unknown',
        };
    }

    /**
     * Get the creator (user) of the game.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Get the scenario for the game.
     */
    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class);
    }

    /**
     * Get the players for the game.
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * Get the turns for the game.
     */
    public function gameTurns(): HasMany
    {
        return $this->hasMany(GameTurn::class);
    }
}
