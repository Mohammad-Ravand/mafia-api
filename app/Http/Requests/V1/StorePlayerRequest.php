<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StorePlayerRequest extends FormRequest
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
            'game_id' => ['required', 'exists:games,id'],
            'user_id' => ['required', 'exists:users,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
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
            'game_id.required' => 'Game ID is required',
            'game_id.exists' => 'The selected game does not exist',
            'user_id.required' => 'User ID is required',
            'user_id.exists' => 'The selected user does not exist',
            'role_id.required' => 'Role ID is required',
            'role_id.exists' => 'The selected role does not exist',
        ];
    }
}
