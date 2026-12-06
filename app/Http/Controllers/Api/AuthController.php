<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    public function logout(Request $request)
        {
            $user = $request->user();
            $token = $user?->currentAccessToken();

            if (! $user || ! $token) {
                return response()->json([
                    'message' => 'Usuario no identificado',
                ], 401);
            }

            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            } else {
                $user->tokens()->where('id', $token->id)->delete();
            }

            return response()->json([
                'message' => 'Sesión cerrada correctamente',
            ], 200);
        }
}