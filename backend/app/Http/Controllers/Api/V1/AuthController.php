<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Helpers\ApiResponse;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('almusiqa')->plainTextToken;

        return ApiResponse::success(
            __('auth.register_success'),
            [
                'user' => new UserResource($user),
                'token' => $token,
            ],
            201
        );
    }


    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {

            return ApiResponse::error(
                __('auth.invalid_credentials'),
                null,
                401
            );

        }

        $user = Auth::user();

        $token = $user->createToken('almusiqa')->plainTextToken;

        return ApiResponse::success(
            __('auth.login_success'),
            [
                'user' => new UserResource($user),
                'token' => $token,
            ]
        );
    }


    public function me()
    {
        return ApiResponse::success(
            __('auth.user_found'),
            [
                'user' => new UserResource(auth()->user())
            ]
        );
    }

    public function logout()
    {
        auth()->user()->currentAccessToken()->delete();

        return ApiResponse::success(
            __('auth.logout_success')
        );
    }
}