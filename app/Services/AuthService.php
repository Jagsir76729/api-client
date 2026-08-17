<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data)
    {
        $user = User::create($data);

        $token = $user->createToken('api-token')->plainTextToken;

        return [
            'token' => $token,
            'user'  => $user,
        ];
    }

    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw validationException::withMessages([
                'emial' => ['Invalid credentails.'],
            ]);
        }

        return [
            'token' => $user->createToken('api-token')->plainTextToken,
            'user'  => $user,
        ];
    }

    public function logout($request)
    {
        $request->user()->currentAccessToken()->delete();

        return [
            'message' => 'Logged out successfully',
        ];
    }

    public function me($request)
    {
        return $request->user();
    }
}
