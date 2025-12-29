<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Register new mahasiswa
    public function register(Request $request)
    {
        $validate = $request->validate([
            'nim' => 'required|string|unique:mahasiswas,nim',
            'nama' => 'required|string',
            'angkatan' => 'required|integer',
            'password' => 'required|string|min:6',
            'prodi_id' => 'required|exists:prodis,id',
        ]);

        $mahasiswa = Mahasiswa::create([
            'nim' => $validate['nim'],
            'nama' => $validate['nama'],
            'angkatan' => $validate['angkatan'],
            'password' => Hash::make($validate['password']),
            'prodi_id' => $validate['prodi_id'],
        ]);

        return response()->json([
            'message' => 'Registration successful', 
            'mahasiswa' => $mahasiswa
        ], 201);
    }

    // Login mahasiswa
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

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
