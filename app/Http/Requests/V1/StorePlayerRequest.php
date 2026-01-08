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
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['required', 'exists:users,id', 'distinct'],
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
            'user_ids.required' => 'User IDs are required',
            'user_ids.array' => 'User IDs must be an array',
            'user_ids.min' => 'At least one user ID is required',
            'user_ids.*.required' => 'Each user ID is required',
            'user_ids.*.exists' => 'One or more selected users do not exist',
            'user_ids.*.distinct' => 'Duplicate user IDs are not allowed',
            'role_id.exists' => 'The selected role does not exist',
        ];
    }
}
