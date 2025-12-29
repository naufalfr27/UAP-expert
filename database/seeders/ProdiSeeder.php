<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('prodis')->truncate();

        $prodis = [
            'Teknologi Informasi',
            'Sistem Informasi',
            'Pendidikan Teknologi Informasi',
            'Teknik Informatika',
            'Teknik Komputer',
        ];

        foreach ($prodis as $prodi) {
            DB::table('prodis')->insert([
                'nama' => $prodi,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::enableForeignKeyConstraints();
    }
}
