<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Detalle del Rol
        DB::statement("
            CREATE OR REPLACE VIEW vista_rol_detalle AS
            SELECT
                Id_Rol AS rol_id,
                Tipo AS rol_nombre
            FROM rol;
        ");

        // Vista 2: Conteo de Usuarios por Rol
        DB::statement("
            CREATE OR REPLACE VIEW vista_rol_conteo_usuarios AS
            SELECT
                r.Id_Rol AS rol_id,
                r.Tipo AS rol_nombre,
                COUNT(u.Id_usuario) AS total_usuarios
            FROM rol r
            LEFT JOIN usuarios u ON u.Id_Rol = r.Id_Rol
            GROUP BY r.Id_Rol, r.Tipo;
        ");

        // Vista 3: Resumen Administrativo
        DB::statement("
            CREATE OR REPLACE VIEW vista_rol_resumen AS
            SELECT
                Id_Rol,
                Tipo,
                CASE
                    WHEN Tipo IN (
                        'RECTOR',
                        'ASISTENTE ADMINISTRATIVO'
                    ) THEN 'Directivo / Alto'
                    ELSE 'Operativo / Estandar'
                END AS nivel_acceso
            FROM rol;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_rol_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_rol_conteo_usuarios;");
        DB::statement("DROP VIEW IF EXISTS vista_rol_detalle;");
    }
};