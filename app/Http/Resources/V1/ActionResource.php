<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class ActionResource extends JsonResource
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
            'player_id' => $this->player_id,
            'target_id' => $this->target_id,
            'type' => [
                'value' => $this->type->value,
                'label' => $this->type->label(),
                'english_label' => $this->type->englishLabel(),
            ],
            'game' => new GameResource($this->whenLoaded('game')),
            'game_turn' => new GameTurnResource($this->whenLoaded('gameTurn')),
            'player' => new PlayerResource($this->whenLoaded('player')),
            'target_player' => new PlayerResource($this->whenLoaded('targetPlayer')),
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
