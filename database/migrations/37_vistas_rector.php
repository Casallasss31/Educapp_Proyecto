<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Perfil directivo
        DB::statement("
            CREATE OR REPLACE VIEW vista_rector_perfil AS
            SELECT
                r.Id_Rector AS rector_id,
                u.Id_usuario AS usuario_id,
                u.Nombres AS rector_nombre,
                u.Apellidos AS rector_apellido,
                u.Correo AS rector_correo,
                u.Numero_Telefono AS rector_telefono
            FROM rector r
            LEFT JOIN usuarios u
                ON r.Id_usuario = u.Id_usuario;
        ");

        // Vista 2: Gestion institucional
        DB::statement("
            CREATE OR REPLACE VIEW vista_rector_gestion AS
            SELECT
                r.Id_Rector AS rector_id,
                CONCAT(u.Nombres, ' ', u.Apellidos) AS nombre_rector,
                'Activo en funciones directivas' AS estado_gestion
            FROM rector r
            LEFT JOIN usuarios u
                ON r.Id_usuario = u.Id_usuario;
        ");

        // Vista 3: Resumen de autoridad
        DB::statement("
            CREATE OR REPLACE VIEW vista_rector_resumen AS
            SELECT
                Id_Rector AS rector_id,
                Id_usuario AS usuario_id
            FROM rector;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_rector_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_rector_gestion;");
        DB::statement("DROP VIEW IF EXISTS vista_rector_perfil;");
    }
};