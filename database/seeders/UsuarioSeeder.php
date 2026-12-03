<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'Nombres' => 'Carlos Alberto',
                'Apellidos' => 'Rodriguez Martinez',
                'Tipo_Documento' => 'CC',
                'Numero_Documento' => 1000000001,
                'Fecha_Nacimiento' => '1975-05-15',
                'Genero' => 'Masculino',
                'Numero_Telefono' => null,
                'Correo' => 'rector@educapp.com',
                'Id_Rol' => 1,
                'Id_EPS' => 1,
                'Id_Grupo_Sanguineo' => 1,
                'Id_Barrio' => 1,
                'contraseña' => Hash::make('EducApp123*'),
            ],
            [
                'Nombres' => 'Laura Marcela',
                'Apellidos' => 'Gomez Torres',
                'Tipo_Documento' => 'CC',
                'Numero_Documento' => 1000000002,
                'Fecha_Nacimiento' => '1990-08-20',
                'Genero' => 'Femenino',
                'Numero_Telefono' => null,
                'Correo' => 'asistente@educapp.com',
                'Id_Rol' => 2,
                'Id_EPS' => 2,
                'Id_Grupo_Sanguineo' => 3,
                'Id_Barrio' => 2,
                'contraseña' => Hash::make('EducApp123*'),
            ],
            [
                'Nombres' => 'Daniel Felipe',
                'Apellidos' => 'Lopez Ramirez',
                'Tipo_Documento' => 'TI',
                'Numero_Documento' => 1000000003,
                'Fecha_Nacimiento' => '2012-03-10',
                'Genero' => 'Masculino',
                'Numero_Telefono' => null,
                'Correo' => 'estudiante@educapp.com',
                'Id_Rol' => 3,
                'Id_EPS' => 1,
                'Id_Grupo_Sanguineo' => 7,
                'Id_Barrio' => 1,
                'contraseña' => Hash::make('EducApp123*'),
            ],
            [
                'Nombres' => 'Maria Fernanda',
                'Apellidos' => 'Ramirez Castro',
                'Tipo_Documento' => 'CC',
                'Numero_Documento' => 1000000004,
                'Fecha_Nacimiento' => '1985-07-25',
                'Genero' => 'Femenino',
                'Numero_Telefono' => null,
                'Correo' => 'acudiente@educapp.com',
                'Id_Rol' => 4,
                'Id_EPS' => 3,
                'Id_Grupo_Sanguineo' => 7,
                'Id_Barrio' => 1,
                'contraseña' => Hash::make('EducApp123*'),
            ],
            [
                'Nombres' => 'Andres Mauricio',
                'Apellidos' => 'Hernandez Perez',
                'Tipo_Documento' => 'CC',
                'Numero_Documento' => 1000000005,
                'Fecha_Nacimiento' => '1988-11-12',
                'Genero' => 'Masculino',
                'Numero_Telefono' => null,
                'Correo' => 'docente@educapp.com',
                'Id_Rol' => 5,
                'Id_EPS' => 2,
                'Id_Grupo_Sanguineo' => 5,
                'Id_Barrio' => 2,
                'contraseña' => Hash::make('EducApp123*'),
            ],
        ];

        foreach ($usuarios as $usuario) {
            DB::table('usuarios')->updateOrInsert(
                ['Correo' => $usuario['Correo']],
                $usuario
            );
        }
    }
}