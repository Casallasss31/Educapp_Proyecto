<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcudienteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('acudiente')->updateOrInsert(
            ['Id_usuario' => 4],
            [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}