<?php

namespace App\Http\Controllers\V1;

use App\Http\Requests\V1\RequestToJoinRequest;
use App\Http\Resources\V1\GameCollection;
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

    public function activeGames(UserService $userService){
        $games = $userService->activeGames();
        return api_success(new GameCollection($games));
    }

    public function requestToJoin(RequestToJoinRequest $request,UserService $userService){
        $validatedData = $request->validated();
        $code = $validatedData['code'];
        $userId = $request->user()->id;
        $result = $userService->requestToJoin($code,$userId);
        if(!$result){
            return api_error('faild request to join');
        }
        return api_success([]);
    }
}
