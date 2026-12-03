<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RectorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rector')->updateOrInsert(
            ['Id_usuario' => 1],
            [
                'Id_profesion' => 1,
            ]
        );
    }
}