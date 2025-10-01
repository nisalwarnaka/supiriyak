<?php

namespace App\Http\Controllers\AddNewUser;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddNewUserRequest;
use App\Models\AddNewUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddNewUserController extends Controller
{
    public function AddNewUser(AddNewUserRequest $request):JsonResponse
    {
        $AllDataNewUser = $request->validated();

        $isExists = AddNewUser:: where('email', $AllDataNewUser['email'])->exists();

        if ($isExists) {
            return response()->json(['message' => 'Email already exists'], 409);
        }
        else{
            AddNewUser::create($AllDataNewUser);
            return response()->json(['message' => 'User added successfully'], 201);
        }
    }
}
