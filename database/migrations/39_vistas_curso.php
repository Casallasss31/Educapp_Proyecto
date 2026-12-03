<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Estructura del curso
        DB::statement("
            CREATE OR REPLACE VIEW vista_curso_detalle AS
            SELECT
                c.Id_Curso AS curso_id,
                CONCAT_WS(
                    ' - ',
                    g.Nombre_Grado,
                    CONCAT('Curso ', c.Id_Curso),
                    c.`Año`
                ) AS curso_nombre,
                g.Id_Grado AS grado_id,
                g.Nombre_Grado AS grado_nombre
            FROM curso c
            LEFT JOIN grado g
                ON c.Id_grado = g.Id_Grado;
        ");

        // Vista 2: Poblacion estudiantil por curso
        DB::statement("
            CREATE OR REPLACE VIEW vista_curso_estudiantes AS
            SELECT
                c.Id_Curso AS curso_id,
                CONCAT_WS(
                    ' - ',
                    g.Nombre_Grado,
                    CONCAT('Curso ', c.Id_Curso),
                    c.`Año`
                ) AS curso_nombre,
                g.Nombre_Grado AS grado_nombre,
                COUNT(DISTINCT m.Id_estudiante)
                    AS total_estudiantes_matriculados
            FROM curso c
            LEFT JOIN grado g
                ON c.Id_grado = g.Id_Grado
            LEFT JOIN estudiante e
                ON e.Id_curso = c.Id_Curso
            LEFT JOIN matricula m
                ON m.Id_estudiante = e.id_estudiante
            GROUP BY
                c.Id_Curso,
                c.`Año`,
                g.Nombre_Grado;
        ");

        // Vista 3: Oferta academica ordenada
        DB::statement("
            CREATE OR REPLACE VIEW vista_curso_resumen AS
            SELECT
                c.Id_Curso AS curso_id,
                CONCAT_WS(
                    ' - ',
                    g.Nombre_Grado,
                    CONCAT('Curso ', c.Id_Curso),
                    c.`Año`
                ) AS curso_nombre,
                g.Nombre_Grado AS grado_nombre
            FROM curso c
            LEFT JOIN grado g
                ON c.Id_grado = g.Id_Grado
            ORDER BY
                g.Id_Grado ASC,
                curso_nombre ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_curso_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_curso_estudiantes;");
        DB::statement("DROP VIEW IF EXISTS vista_curso_detalle;");
    }
};