<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Register new mahasiswa
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'message' => 'Registration successful', 
            'mahasiswa' => $mahasiswa
        ], 201);
    }

    // Login mahasiswa
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        $mahasiswa = Mahasiswa::where('nim', $credentials['nim'])->first();

        if(!$mahasiswa || !Hash::check($credentials['password'], $mahasiswa->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $mahasiswa->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    // Logout mahasiswa
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout successful']);
    }    
}
