<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScenarioRequest extends FormRequest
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
        $scenarioId = $this->route('id');

        return [
            'name' => ['sometimes', 'string', 'max:255', "unique:scenarios,name,{$scenarioId}"],
            'active' => ['sometimes', 'boolean'],
            'role_ids' => ['sometimes', 'array'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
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
            'name.unique' => 'Scenario name already exists',
            'active.boolean' => 'Active must be true or false',
            'role_ids.array' => 'Role IDs must be an array',
            'role_ids.*.integer' => 'Each role ID must be an integer',
            'role_ids.*.exists' => 'One or more role IDs are invalid',
        ];
    }
}
