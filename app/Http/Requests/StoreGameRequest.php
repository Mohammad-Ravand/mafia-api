<?php

namespace App\Http\Requests;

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
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:games,code'],
            'turn_time' => ['required', 'integer', 'min:30', 'max:300'],
            'player_count' => ['required', 'integer', 'min:4', 'max:20'],
            'citizen_count' => ['required', 'integer', 'min:2'],
            'mafia_count' => ['required', 'integer', 'min:1'],
        ];
    }
}
