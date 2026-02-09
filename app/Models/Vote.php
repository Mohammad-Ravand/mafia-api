<?php

namespace App\Models;

use App\Enums\VoteType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    /** @use HasFactory<\Database\Factories\VoteFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'game_turn_id',
        'voter_id',
        'voted_id',
        'type',
        'is_accepted'
    ];

    protected $casts = [
        'type' => VoteType::class,
        'is_accepted'=> 'boolean'
    ];

    /**
     * Get the game that the vote belongs to.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Get the game turn that the vote belongs to.
     */
    public function gameTurn(): BelongsTo
    {
        return $this->belongsTo(GameTurn::class);
    }

    /**
     * Get the player who voted (voter).
     */
    public function voter(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'voter_id');
    }

    /**
     * Get the player who was voted for (voted).
     */
    public function voted(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'voted_id');
    }
}
