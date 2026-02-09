<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class ActionReportResource extends JsonResource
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
            'type' => [
                'value' => $this->type->value,
                'label' => $this->type->label(),
                'english_label' => $this->type->englishLabel(),
            ],
            'player' => [
                'id'=> $this->player->id,
                'full_name'=>$this->player?->user?->full_name,
                'role_name'=>$this->player?->role?->name
            ],
            'target_player' =>[
                'id'=> $this->player->id,
                'full_name'=>$this->player?->user?->full_name,
                'role_name'=>$this->player?->role?->name
            ],
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
