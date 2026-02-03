<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class GameTurnResource extends JsonResource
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
            'type' => [
                'value' => $this->type->value,
                'label' => $this->type->label(),
                'english_label' => $this->type->englishLabel(),
            ],
            'player_count' => $this->player_count,
            'total_time' => $this->total_time,
            'voting_open' => $this->voting_open,
            'citizen_count' => $this->citizen_count,
            'mafia_count' => $this->mafia_count,
            'game' => new GameResource($this->whenLoaded('game')),
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
