<?php

namespace App\Models;

use App\Enums\NightActionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NightAction extends Model
{
    /** @use HasFactory<\Database\Factories\ActionFactory> */
    use HasFactory;
    protected $table = 'night_actions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'game_turn_id',
        'player_id',
        'target_id',
        'type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => NightActionType::class,
    ];

    /**
     * Get the game that the action belongs to.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Get the game turn that the action belongs to.
     */
    public function gameTurn(): BelongsTo
    {
        return $this->belongsTo(GameTurn::class);
    }

    /**
     * Get the player who performed the action.
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'player_id');
    }

    /**
     * Get the target player of the action.
     */
    public function targetPlayer(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'target_id');
    }
}
