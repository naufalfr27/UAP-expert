<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\ProdiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
    Route::get('/mahasiswa/prodi/{prodi}', [MahasiswaController::class, 'filterByProdi']);

    Route::get('/matakuliah/all', [MatakuliahController::class, 'index']);
    Route::post('/matakuliah/enroll', [MatakuliahController::class, 'enrollMatakuliah']);
    Route::get('/matakuliah', [MatakuliahController::class, 'listMatakuliah']);

    Route::get('/prodi', [ProdiController::class, 'index']);

    Route::post('/logout', [AuthController::class, 'logout']);
});


