<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Malla curricular
        DB::statement("
            CREATE OR REPLACE VIEW vista_materia_detalle AS
            SELECT
                m.Id_Materia AS materia_id,
                m.Nombre_Materia AS materia_nombre,
                a.Id_Area AS area_id,
                a.Nombre_Area AS area_nombre
            FROM materia m
            LEFT JOIN area a
                ON m.Id_area = a.Id_Area;
        ");

        // Vista 2: Control operativo de asignaturas
        DB::statement("
            CREATE OR REPLACE VIEW vista_materia_asignacion AS
            SELECT
                m.Id_Materia AS materia_id,
                m.Nombre_Materia AS materia_nombre,
                a.Nombre_Area AS area_nombre,
                COUNT(db.Id_detalle_boletin)
                    AS total_calificaciones_registradas
            FROM materia m
            LEFT JOIN area a
                ON m.Id_area = a.Id_Area
            LEFT JOIN boletin b
                ON b.Id_materia = m.Id_Materia
            LEFT JOIN detalle_boletin db
                ON db.Id_boletin = b.Id_Boletin
            GROUP BY
                m.Id_Materia,
                m.Nombre_Materia,
                a.Nombre_Area;
        ");

        // Vista 3: Catalogo general ordenado
        DB::statement("
            CREATE OR REPLACE VIEW vista_materia_resumen AS
            SELECT
                m.Id_Materia AS materia_id,
                m.Nombre_Materia AS materia_nombre,
                a.Nombre_Area AS area_nombre
            FROM materia m
            LEFT JOIN area a
                ON m.Id_area = a.Id_Area
            ORDER BY m.Nombre_Materia ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_materia_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_materia_asignacion;");
        DB::statement("DROP VIEW IF EXISTS vista_materia_detalle;");
    }
};