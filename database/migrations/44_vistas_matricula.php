<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Identificar la columna del estado
        $estado = 'NULL';

        foreach ([
            'Estado',
            'Estado_Matricula',
            'Estado_Estudiante'
        ] as $columna) {
            if (Schema::hasColumn('matricula', $columna)) {
                $estado = "m.`{$columna}`";
                break;
            }
        }

        // Identificar la fecha de matricula
        $fechaMatricula = 'NULL';

        foreach ([
            'Fecha_Matricula',
            'Fecha_Registro',
            'created_at'
        ] as $columna) {
            if (Schema::hasColumn('matricula', $columna)) {
                $fechaMatricula = "m.`{$columna}`";
                break;
            }
        }

        // Vista 1: Proceso de matricula detallado
        DB::statement("
            CREATE OR REPLACE VIEW vista_matricula_detalle AS
            SELECT
                m.Id_Matricula AS matricula_id,
                CONCAT(u.Nombres, ' ', u.Apellidos)
                    AS estudiante_nombre_completo,
                CASE
                    WHEN c.Id_Curso IS NULL THEN NULL
                    ELSE CONCAT_WS(
                        ' - ',
                        g.Nombre_Grado,
                        CONCAT('Curso ', c.Id_Curso),
                        c.`Año`
                    )
                END AS curso_nombre,
                {$estado} AS matricula_estado,
                {$fechaMatricula} AS fecha_matricula
            FROM matricula m
            LEFT JOIN estudiante e
                ON m.Id_estudiante = e.id_estudiante
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario
            LEFT JOIN curso c
                ON e.Id_curso = c.Id_Curso
            LEFT JOIN grado g
                ON c.Id_grado = g.Id_Grado;
        ");

        // Vista 2: Estadisticas por estado de matricula
        DB::statement("
            CREATE OR REPLACE VIEW vista_matricula_estadistica AS
            SELECT
                {$estado} AS matricula_estado,
                COUNT(DISTINCT m.Id_estudiante)
                    AS total_estudiantes
            FROM matricula m
            GROUP BY matricula_estado;
        ");

        // Vista 3: Resumen academico de matriculas
        DB::statement("
            CREATE OR REPLACE VIEW vista_matricula_resumen AS
            SELECT
                m.Id_Matricula AS matricula_id,
                m.Id_estudiante AS estudiante_id,
                e.Id_curso AS curso_id,
                {$estado} AS matricula_estado
            FROM matricula m
            LEFT JOIN estudiante e
                ON m.Id_estudiante = e.id_estudiante
            ORDER BY m.Id_Matricula DESC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_matricula_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_matricula_estadistica;");
        DB::statement("DROP VIEW IF EXISTS vista_matricula_detalle;");
    }
};