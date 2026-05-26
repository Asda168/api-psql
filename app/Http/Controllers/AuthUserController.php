<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\{
    User
};
use App\Http\Requests\Auth\LoginRequest ;
use App\Http\Resources\Auth\UserLoginResources;

class AuthUserController extends Controller
{
    public function login(LoginRequest $request){
        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (!Auth::attempt($credentials)) {
            return fail('Invalid credentials');
        }

        $user = Auth::user();

        return success([
            'user'  => new UserLoginResources($user),
            'token' => $this->generateToken($user),
        ]);
    }

    private function generateToken(User $user, string $tokenName = 'auth'): string
    {
        $user->tokens()->delete();

        return $user->createToken($tokenName)->plainTextToken;
    }
}
