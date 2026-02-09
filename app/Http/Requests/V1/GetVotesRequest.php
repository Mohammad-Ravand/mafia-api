<?php

namespace App\Http\Requests\V1;

use App\Enums\VoteType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class GetVotesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'type' => $this->input('type', VoteType::DEFENDING->value),
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'integer',
                new Enum(VoteType::class),
            ],
        ];
    }
}
