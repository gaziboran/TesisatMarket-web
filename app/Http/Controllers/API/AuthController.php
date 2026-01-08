<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || $user->password !== $request->password) {
            throw ValidationException::withMessages([
                'username' => ['Girilen bilgiler hatalı.'],
            ]);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Giriş başarılı',
            'data' => [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:User',
            'password' => 'required|string|min:6',
            'email' => 'nullable|email|unique:User',
            'phone' => 'nullable|string',
            'fullName' => 'nullable|string'
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => $request->password,
            'email' => $request->email,
            'phone' => $request->phone,
            'fullName' => $request->fullName,
            'roleId' => 1
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Kayıt başarılı',
            'data' => [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status' => 'success', 'message' => 'Çıkış başarılı']);
    }

    public function refreshToken(Request $request)
    {
        $user = $request->user();
        $user->currentAccessToken()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['status' => 'success', 'message' => 'Token yenilendi', 'data' => ['token' => $token, 'token_type' => 'Bearer']]);
    }

    public function me(Request $request)
    {
        return response()->json(['status' => 'success', 'data' => ['user' => $request->user()]]);
    }
} 