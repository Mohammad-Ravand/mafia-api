<?php

namespace App\Http\Requests\V1;

use App\Enums\GameStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateGameRequest extends FormRequest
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
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', new Enum(GameStatus::class)],
            'turn_time' => ['sometimes', 'integer', 'min:30', 'max:300'],
            'player_count' => ['sometimes', 'integer', 'min:4', 'max:20'],
            'citizen_count' => ['sometimes', 'integer', 'min:2'],
            'mafia_count' => ['sometimes', 'integer', 'min:1'],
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
            'status.enum' => 'Status must be 1 (Waiting), 2 (Processing), or 3 (Ended)',
            'turn_time.min' => 'Turn time must be at least 30 seconds',
            'turn_time.max' => 'Turn time cannot exceed 300 seconds',
            'player_count.min' => 'Minimum 4 players are required',
            'player_count.max' => 'Maximum 20 players are allowed',
        ];
    }
}
