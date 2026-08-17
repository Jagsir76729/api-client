<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected \App\Services\AuthService $authService)
    {
    }
    public function register(\App\Http\Requests\RegisterRequest $request)
    {

        return response()->json($this->authService->register($request->validated()), 201);
    }

    public function login(\App\Http\Requests\LoginRequest $request)
    {
        return response()->json($this->authService->login($request->validated()));

    }

    public function logout(Request $request)
    {
        return response()->json($this->authService->logout($request));
    }

    public function me(Request $request)
    {
        return response()->json($this->authService->me($request));
    }
}
