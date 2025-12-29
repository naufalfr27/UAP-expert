<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user();

        $mahasiswas = Mahasiswa::with('prodi')
                                ->where('nim', '!=', $mahasiswa->nim)->get();

        return response()->json([
            'message' => 'List Mahasiswa',
            'mahasiswas' => $mahasiswas
        ]);
    }

    public function filterByProdi(Prodi $prodi)
    {
        $mahasiswa = Auth::user();

        $mahasiswas = Mahasiswa::with('prodi')
                                ->where('prodi_id', $prodi->id)
                                ->where('nim', '!=', $mahasiswa->nim)
                                ->get();

        return response()->json([-
            'message' => 'List Mahasiswa in Prodi: ' . $prodi->nama,
            'mahasiswas' => $mahasiswas
        ]);
    }
}
