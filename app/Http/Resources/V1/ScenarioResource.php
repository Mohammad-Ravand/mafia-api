<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class ScenarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // index for pagination
            'id' => $this->id,
            'name' => $this->name,
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
