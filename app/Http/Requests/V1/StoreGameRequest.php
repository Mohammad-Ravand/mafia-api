<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreGameRequest extends FormRequest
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
            'scenario_id'=>['required', 'exists:scenarios,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:games,code'],
            'turn_time' => ['required', 'integer', 'min:30', 'max:300'],
            'player_count' => ['required', 'integer', 'min:4', 'max:20'],
            'citizen_count' => ['required', 'integer', 'min:2'],
            'mafia_count' => ['required', 'integer', 'min:1'],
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
            'name.required' => 'Game name is required',
            'turn_time.required' => 'Turn time is required',
            'turn_time.min' => 'Turn time must be at least 30 seconds',
            'turn_time.max' => 'Turn time cannot exceed 300 seconds',
            'player_count.required' => 'Player count is required',
            'player_count.min' => 'Minimum 4 players are required',
            'player_count.max' => 'Maximum 20 players are allowed',
            'citizen_count.required' => 'Citizen count is required',
            'mafia_count.required' => 'Mafia count is required',
        ];
    }
}
