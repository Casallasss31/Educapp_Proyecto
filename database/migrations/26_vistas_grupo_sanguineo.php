<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Maestra de grupos sanguineos
        DB::statement("
            CREATE OR REPLACE VIEW vista_grupo_sanguineo_maestra AS
            SELECT
                Id_GRUPO_SANGUINEO AS grupo_id,
                Grupo AS grupo_sanguineo,
                RH AS factor_rh
            FROM grupo_sanguineo;
        ");

        // Vista 2: Estadistica de usuarios por grupo sanguineo
        DB::statement("
            CREATE OR REPLACE VIEW vista_grupo_sanguineo_estadistica AS
            SELECT
                gs.Id_GRUPO_SANGUINEO AS grupo_id,
                gs.Grupo AS grupo_sanguineo,
                gs.RH AS factor_rh,
                COUNT(u.Id_usuario) AS total_usuarios
            FROM grupo_sanguineo gs
            LEFT JOIN usuarios u
                ON u.Id_Grupo_Sanguineo = gs.Id_GRUPO_SANGUINEO
            GROUP BY
                gs.Id_GRUPO_SANGUINEO,
                gs.Grupo,
                gs.RH;
        ");

        // Vista 3: Distribucion general de grupos sanguineos
        DB::statement("
            CREATE OR REPLACE VIEW vista_grupo_sanguineo_criticos AS
            SELECT
                gs.Id_GRUPO_SANGUINEO AS grupo_id,
                gs.Grupo AS grupo_sanguineo,
                gs.RH AS factor_rh,
                COUNT(u.Id_usuario) AS cantidad_personas
            FROM grupo_sanguineo gs
            LEFT JOIN usuarios u
                ON u.Id_Grupo_Sanguineo = gs.Id_GRUPO_SANGUINEO
            GROUP BY
                gs.Id_GRUPO_SANGUINEO,
                gs.Grupo,
                gs.RH
            ORDER BY cantidad_personas DESC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_grupo_sanguineo_criticos;");
        DB::statement("DROP VIEW IF EXISTS vista_grupo_sanguineo_estadistica;");
        DB::statement("DROP VIEW IF EXISTS vista_grupo_sanguineo_maestra;");
    }
};