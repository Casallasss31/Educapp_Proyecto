<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Boletin academico general
        DB::statement("
            CREATE OR REPLACE VIEW vista_boletin_detalle AS
            SELECT
                b.Id_Boletin AS boletin_id,
                CONCAT(u.Nombres, ' ', u.Apellidos)
                    AS estudiante_nombre_completo,
                CASE
                    WHEN cs.Id_Curso IS NULL THEN NULL
                    ELSE CONCAT_WS(
                        ' - ',
                        g.Nombre_Grado,
                        CONCAT('Curso ', cs.Id_Curso),
                        cs.`Año`
                    )
                END AS curso_nombre,
                b.Periodo AS periodo_academico
            FROM boletin b
            LEFT JOIN estudiante e
                ON b.Id_estudiante = e.id_estudiante
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario
            LEFT JOIN curso cs
                ON e.Id_curso = cs.Id_Curso
            LEFT JOIN grado g
                ON cs.Id_grado = g.Id_Grado;
        ");

        // Vista 2: Conteo de materias evaluadas
        DB::statement("
            CREATE OR REPLACE VIEW vista_boletin_rendimiento AS
            SELECT
                b.Id_Boletin AS boletin_id,
                b.Periodo AS periodo_academico,
                COUNT(DISTINCT CASE
                    WHEN db.Id_detalle_boletin IS NOT NULL
                    THEN b.Id_materia
                END) AS total_materias_evaluadas
            FROM boletin b
            LEFT JOIN detalle_boletin db
                ON db.Id_boletin = b.Id_Boletin
            GROUP BY
                b.Id_Boletin,
                b.Periodo;
        ");

        // Vista 3: Resumen cronologico de boletines
        DB::statement("
            CREATE OR REPLACE VIEW vista_boletin_resumen AS
            SELECT
                b.Id_Boletin AS boletin_id,
                b.Id_estudiante AS estudiante_id,
                e.Id_curso AS curso_id,
                b.Periodo AS periodo_academico
            FROM boletin b
            LEFT JOIN estudiante e
                ON b.Id_estudiante = e.id_estudiante
            ORDER BY b.Periodo ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_boletin_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_boletin_rendimiento;");
        DB::statement("DROP VIEW IF EXISTS vista_boletin_detalle;");
    }
};