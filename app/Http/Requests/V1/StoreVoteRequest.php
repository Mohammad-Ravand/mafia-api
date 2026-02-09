<?php

namespace App\Http\Requests\V1;

use App\Enums\VoteType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreVoteRequest extends FormRequest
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
            'voted_id' => [
                'required',
                'exists:players,id',
            ],
            'type' => ['required', new Enum(VoteType::class)],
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
            'game_id.exists' => 'Game not found',
            'game_turn_id.required' => 'Game turn ID is required',
            'game_turn_id.exists' => 'Game turn not found',
            'voted_id.required' => 'Voted player ID is required',
            'voted_id.exists' => 'Voted player not found',
            'voted_id.different' => 'You cannot vote for yourself',
            'vote.required' => 'Vote is required',
            'vote.string' => 'Vote must be a string',
            'vote.max' => 'Vote cannot exceed 255 characters',
        ];
    }
}
