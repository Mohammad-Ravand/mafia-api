<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class VoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'game_id' => $this->game_id,
            'game_turn_id' => $this->game_turn_id,
            'voter_id' => $this->voter_id,
            'voted_id' => $this->voted_id,
            'vote' => $this->vote,
            'game' => new GameResource($this->whenLoaded('game')),
            'game_turn' => new GameTurnResource($this->whenLoaded('gameTurn')),
            'voter' => new PlayerResource($this->whenLoaded('voter')),
            'voted' => new PlayerResource($this->whenLoaded('voted')),
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
