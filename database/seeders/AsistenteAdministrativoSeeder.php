<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsistenteAdministrativoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('asistente_administrativo')->updateOrInsert(
            ['Id_usuario' => 2],
            [
                'Id_profesion' => 3,
            ]
        );
    }
}