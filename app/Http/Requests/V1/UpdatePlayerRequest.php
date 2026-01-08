<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlayerRequest extends FormRequest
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
            'role_id' => ['sometimes', 'exists:roles,id'],
            'nickname' => ['sometimes', 'string', 'max:255'],
            'is_alive' => ['sometimes', 'boolean'],
            'position' => ['sometimes', 'integer', 'min:1'],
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
            'role_id.exists' => 'The selected role does not exist',
            'nickname.string' => 'Nickname must be a string',
            'nickname.max' => 'Nickname cannot exceed 255 characters',
            'is_alive.boolean' => 'Is alive must be true or false',
            'position.integer' => 'Position must be an integer',
            'position.min' => 'Position must be at least 1',
        ];
    }
}
