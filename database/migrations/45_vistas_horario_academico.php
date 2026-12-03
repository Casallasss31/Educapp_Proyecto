<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Programacion de clases
        DB::statement("
            CREATE OR REPLACE VIEW vista_horario_detalle AS
            SELECT
                h.Id_Horario_Academico AS horario_id,
                CASE
                    WHEN c.Id_Curso IS NULL THEN NULL
                    ELSE CONCAT_WS(
                        ' - ',
                        g.Nombre_Grado,
                        CONCAT('Curso ', c.Id_Curso),
                        c.`Año`
                    )
                END AS curso_nombre,
                m.Nombre_Materia AS materia_nombre,
                CONCAT(u.Nombres, ' ', u.Apellidos)
                    AS docente_nombre_completo,
                h.Dias_semana AS dia_semana,
                h.Hora_inicio AS hora_inicio,
                h.Horario_final AS hora_fin
            FROM horario_academico h
            LEFT JOIN curso c
                ON h.Id_curso = c.Id_Curso
            LEFT JOIN grado g
                ON c.Id_grado = g.Id_Grado
            LEFT JOIN materia m
                ON h.Id_materia = m.Id_Materia
            LEFT JOIN docente d
                ON c.Id_docente = d.Id_Docente
            LEFT JOIN usuarios u
                ON d.Id_usuario = u.Id_usuario;
        ");

        // Vista 2: Distribucion por dia de la semana
        DB::statement("
            CREATE OR REPLACE VIEW vista_horario_distribucion AS
            SELECT
                h.Dias_semana AS dia_semana,
                COUNT(h.Id_Horario_Academico)
                    AS total_clases_programadas
            FROM horario_academico h
            GROUP BY h.Dias_semana;
        ");

        // Vista 3: Resumen logistico de horarios
        DB::statement("
            CREATE OR REPLACE VIEW vista_horario_resumen AS
            SELECT
                Id_Horario_Academico AS horario_id,
                Id_curso AS curso_id,
                Id_materia AS materia_id,
                Dias_semana AS dia_semana
            FROM horario_academico
            ORDER BY Dias_semana ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_horario_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_horario_distribucion;");
        DB::statement("DROP VIEW IF EXISTS vista_horario_detalle;");
    }
};