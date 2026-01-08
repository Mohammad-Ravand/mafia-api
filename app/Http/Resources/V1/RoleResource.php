<?php

namespace App\Http\Resources\V1;

use App\Enums\RoleType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class RoleResource extends JsonResource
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
            'name' => $this->name,
            'type' => [
                'value'=> $this->type->value,
                'label' => $this->type->label()
            ],
            'description' => $this->description,
            'created_at' => Jalalian::fromDateTime($this->created_at)
                ->format('Y/m/d H:i'),
            'updated_at' => Jalalian::fromDateTime($this->updated_at)
                ->format('Y/m/d H:i'),
        ];
    }
}
