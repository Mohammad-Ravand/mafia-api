<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'status' => ['sometimes', 'integer', 'in:1,2,3'],
            'turn_time' => ['sometimes', 'integer', 'min:30', 'max:300'],
            'player_count' => ['sometimes', 'integer', 'min:4', 'max:20'],
            'citizen_count' => ['sometimes', 'integer', 'min:2'],
            'mafia_count' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
