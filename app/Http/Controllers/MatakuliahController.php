<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnrollMatakuliahRequest;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatakuliahController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user();
        
        $matakuliah = Matakuliah::all();

        return response()->json([
            'message' => 'List Matakuliah',
            'matakuliah' => $matakuliah
        ], 200);
    }

    // mahasiswa mengambil matakuliah
    public function enrollMatakuliah(EnrollMatakuliahRequest $request)
    {
        $mahasiswa = Auth::user();

        $validated = $request->validated();

        $cekEnroll = $mahasiswa->matakuliahs()->where('matakuliahs.id', $validated['mkId'])->first();
        
        if($cekEnroll){
            return response()->json([
                'message' => 'Matakuliah sudah di ambil sebelumnya'
            ], 400);
        }        

        $mahasiswa->matakuliahs()->attach($validated['mkId']);

        return response()->json([
            'message' => 'Matakuliah berhasil di ambil'
        ], 200);
    }

    // daftar matakuliah yang di ambil mahasiswa
    public function listMatakuliah()
    {
        $mahasiswa = Auth::user();

        $matakuliah = $mahasiswa->matakuliahs;

        return response()->json([
            'message' => 'List Matakuliah yang di ambil',
            'matakuliah' => $matakuliah
        ], 200);
    }
}
