<?php

namespace App\Http\Controllers\V1;

use App\Http\Resources\V1\UserCollection;
use App\Http\Services\UserService;
use Illuminate\Http\Request;

class UsersController
{
    public function index(Request $request, UserService $userService){
        $search = $request->query('search') ?? null;
        if (!$search) {
            return api_success(collect([]));
        }

        $users = $userService->usersList($search);

        return api_success(new UserCollection($users));
    }
}
