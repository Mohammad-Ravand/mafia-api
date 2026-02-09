<?php

namespace App\Http\Requests\V1;

use App\Enums\NightActionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreGameActionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Get valid enum case names (lowercase) for validation
        $validTypes = array_map(
            fn($case) => strtolower($case->name),
            NightActionType::cases()
        );

        return [
            'type' => [
                'required',
                new Enum(NightActionType::class)
            ],
            'target_id' => ['required', 'exists:players,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Night Action type is required',
            'type.string' => 'Night Action type must be a string',
            'type.in' => 'Night Action type must be either "kill" or "save"',
            'target_id.required' => 'Target player ID is required',
            'target_id.exists' => 'Target player not found',
        ];
    }
}

