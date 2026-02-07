<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class GameResource extends JsonResource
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
            'scenario' => ScenarioResource::make($this->whenLoaded('scenario')),
            'name' => $this->name,
            'code' => $this->code,
            'status' => [
                'value' => $this->status,
                'label' => $this->status->label(),
            ],
            'players' => PlayerResource::collection($this->whenLoaded('players')),
            'turn_time' => $this->turn_time,
            'player_count' => $this->player_count,
            'citizen_count' => $this->citizen_count,
            'mafia_count' => $this->mafia_count,
            'creator_id' => $this->creator_id,
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
