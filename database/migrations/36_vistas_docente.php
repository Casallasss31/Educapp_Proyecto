<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Perfil integral del docente
        DB::statement("
            CREATE OR REPLACE VIEW vista_docente_perfil AS
            SELECT
                d.Id_Docente AS docente_id,
                u.Id_usuario AS usuario_id,
                u.Nombres AS docente_nombre,
                u.Apellidos AS docente_apellido,
                u.Correo AS docente_correo,
                u.Numero_Telefono AS docente_telefono,
                p.Nombre_Profesion AS profesion_nombre
            FROM docente d
            LEFT JOIN usuarios u
                ON d.Id_usuario = u.Id_usuario
            LEFT JOIN profesion p
                ON d.Id_profesion = p.Id_Profesion;
        ");

        // Vista 2: Asignacion academica
        DB::statement("
            CREATE OR REPLACE VIEW vista_docente_asignacion AS
            SELECT
                d.Id_Docente AS docente_id,
                u.Nombres AS docente_nombre,
                u.Apellidos AS docente_apellido,
                COUNT(h.Id_Horario_Academico) AS total_clases_asignadas
            FROM docente d
            LEFT JOIN usuarios u
                ON d.Id_usuario = u.Id_usuario
            LEFT JOIN curso c
                ON c.Id_docente = d.Id_Docente
            LEFT JOIN horario_academico h
                ON h.Id_curso = c.Id_Curso
            GROUP BY
                d.Id_Docente,
                u.Nombres,
                u.Apellidos;
        ");

        // Vista 3: Resumen del personal docente
        DB::statement("
            CREATE OR REPLACE VIEW vista_docente_resumen AS
            SELECT
                d.Id_Docente AS docente_id,
                CONCAT(u.Nombres, ' ', u.Apellidos) AS nombre_completo,
                u.Correo AS correo_contacto
            FROM docente d
            LEFT JOIN usuarios u
                ON d.Id_usuario = u.Id_usuario
            ORDER BY u.Apellidos ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_docente_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_docente_asignacion;");
        DB::statement("DROP VIEW IF EXISTS vista_docente_perfil;");
    }
};