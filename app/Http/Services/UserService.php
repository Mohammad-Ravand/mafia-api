<?php

namespace App\Http\Services;

use App\Models\User;

class UserService
{
    public function usersList(string $search){
        if (!$search) {
            return collect(); // empty array
        }

        return User::query()
            ->where('mobile', $search) // EXACT match
            ->paginate();
    }
}
