<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdiController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user();

        $prodis = Prodi::all();

        return response()->json([
            'message' => 'List Prodi',
            'prodis' => $prodis
        ]);
    }
}
