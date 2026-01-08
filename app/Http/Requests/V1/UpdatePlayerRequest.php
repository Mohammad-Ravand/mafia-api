<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'game_id' => ['sometimes', 'exists:games,id'],
            'user_id' => ['sometimes', 'exists:users,id'],
            'role_id' => ['sometimes', 'nullable', 'exists:roles,id'],
            'is_alive' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $playerId = $this->route('id');
            $gameId = $this->input('game_id');
            $userId = $this->input('user_id');

            // If either game_id or user_id is being updated, check for unique constraint
            if ($gameId || $userId) {
                $player = \App\Models\Player::find($playerId);

                if ($player) {
                    // Use existing values if not being updated
                    $checkGameId = $gameId ?? $player->game_id;
                    $checkUserId = $userId ?? $player->user_id;

                    // Check if this combination already exists (excluding current player)
                    $exists = \App\Models\Player::where('game_id', $checkGameId)
                        ->where('user_id', $checkUserId)
                        ->where('id', '!=', $playerId)
                        ->exists();

                    if ($exists) {
                        $validator->errors()->add(
                            'user_id',
                            'This user is already registered in this game.'
                        );
                    }
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'game_id.exists' => 'The selected game does not exist',
            'user_id.exists' => 'The selected user does not exist',
            'role_id.exists' => 'The selected role does not exist',
            'is_alive.boolean' => 'Is alive must be true or false',
            'position.integer' => 'Position must be an integer',
            'position.min' => 'Position must be at least 1',
        ];
    }
}
