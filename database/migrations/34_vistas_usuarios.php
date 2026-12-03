<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Perfil integral del usuario
        DB::statement("
            CREATE OR REPLACE VIEW vista_usuarios_integral AS
            SELECT
                u.Id_usuario AS usuario_id,
                u.Nombres AS usuario_nombre,
                u.Apellidos AS usuario_apellido,
                u.Correo AS usuario_correo,
                r.Tipo AS rol_nombre,
                e.Nombre_Eps AS eps_nombre,
                CONCAT(gs.Grupo, ' ', gs.RH) AS grupo_sanguineo,
                b.Nombre_Barrio AS barrio_nombre
            FROM usuarios u
            LEFT JOIN rol r
                ON u.Id_Rol = r.Id_Rol
            LEFT JOIN eps e
                ON u.Id_EPS = e.Id_EPS
            LEFT JOIN grupo_sanguineo gs
                ON u.Id_Grupo_Sanguineo = gs.Id_GRUPO_SANGUINEO
            LEFT JOIN barrio b
                ON u.Id_Barrio = b.Id_Barrio;
        ");

        // Vista 2: Directorio de usuarios y contacto
        DB::statement("
            CREATE OR REPLACE VIEW vista_usuarios_directorio AS
            SELECT
                u.Id_usuario AS usuario_id,
                u.Nombres AS usuario_nombre,
                u.Apellidos AS usuario_apellido,
                u.Correo AS usuario_correo,
                u.Numero_Telefono AS usuario_telefono,
                b.Direccion AS usuario_direccion
            FROM usuarios u
            LEFT JOIN barrio b
                ON u.Id_Barrio = b.Id_Barrio;
        ");

        // Vista 3: Estadistica de usuarios por rol
        DB::statement("
            CREATE OR REPLACE VIEW vista_usuarios_estadistica AS
            SELECT
                u.Id_Rol AS rol_id,
                r.Tipo AS rol_nombre,
                COUNT(u.Id_usuario) AS total_usuarios
            FROM usuarios u
            LEFT JOIN rol r
                ON u.Id_Rol = r.Id_Rol
            GROUP BY
                u.Id_Rol,
                r.Tipo;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_usuarios_estadistica;");
        DB::statement("DROP VIEW IF EXISTS vista_usuarios_directorio;");
        DB::statement("DROP VIEW IF EXISTS vista_usuarios_integral;");
    }
};