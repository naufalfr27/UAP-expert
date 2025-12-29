<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('matakuliahs')->truncate();

        $matakuliahs = [
            'Pemrograman Dasar',
            'Pemrograman Lanjut',
            'Algoritma Struktur Data',
            'Sistem Basis Data',
            'Jaringan Komputer Dasar',
        ];

        foreach ($matakuliahs as $matakuliah) {
            DB::table('matakuliahs')->insert([
                'nama' => $matakuliah,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::enableForeignKeyConstraints();
    }
}
