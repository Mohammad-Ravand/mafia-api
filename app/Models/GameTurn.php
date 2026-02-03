<?php

namespace App\Models;

use App\Enums\GameTurnType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameTurn extends Model
{
    /** @use HasFactory<\Database\Factories\GameTurnFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'type',
        'player_count',
        'total_time',
        'voting_open',
        'citizen_count',
        'mafia_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => GameTurnType::class,
        'player_count' => 'integer',
        'total_time' => 'integer',
        'voting_open' => 'boolean',
        'citizen_count' => 'integer',
        'mafia_count' => 'integer',
    ];

    /**
     * Get the game that the turn belongs to.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
