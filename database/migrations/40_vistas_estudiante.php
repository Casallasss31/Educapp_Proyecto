<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Expediente estudiantil integral
        DB::statement("
            CREATE OR REPLACE VIEW vista_estudiante_integral AS
            SELECT
                e.id_estudiante AS estudiante_id,
                u.Id_usuario AS usuario_id,
                u.Nombres AS estudiante_nombre,
                u.Apellidos AS estudiante_apellido,
                u.Correo AS estudiante_correo,
                u.Numero_Telefono AS estudiante_telefono,
                g.Nombre_Grado AS grado_nombre,
                CONCAT(ac_u.Nombres, ' ', ac_u.Apellidos)
                    AS acudiente_nombre_completo
            FROM estudiante e
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario
            LEFT JOIN curso c
                ON e.Id_curso = c.Id_Curso
            LEFT JOIN grado g
                ON c.Id_grado = g.Id_Grado
            LEFT JOIN acudiente ac
                ON e.id_acudiente = ac.id_acudiente
            LEFT JOIN usuarios ac_u
                ON ac.Id_usuario = ac_u.Id_usuario;
        ");

        // Vista 2: Directorio escolar
        DB::statement("
            CREATE OR REPLACE VIEW vista_estudiante_directorio AS
            SELECT
                e.id_estudiante AS estudiante_id,
                u.Nombres AS estudiante_nombre,
                u.Apellidos AS estudiante_apellido,
                u.Correo AS estudiante_correo,
                b.Direccion AS estudiante_direccion
            FROM estudiante e
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario
            LEFT JOIN barrio b
                ON u.Id_Barrio = b.Id_Barrio;
        ");

        // Vista 3: Estadistica demografica por grado
        DB::statement("
            CREATE OR REPLACE VIEW vista_estudiante_estadistica AS
            SELECT
                g.Id_Grado AS grado_id,
                g.Nombre_Grado AS grado_nombre,
                COUNT(e.id_estudiante) AS total_estudiantes
            FROM grado g
            LEFT JOIN curso c
                ON c.Id_grado = g.Id_Grado
            LEFT JOIN estudiante e
                ON e.Id_curso = c.Id_Curso
            GROUP BY
                g.Id_Grado,
                g.Nombre_Grado
            ORDER BY g.Id_Grado ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_estudiante_estadistica;");
        DB::statement("DROP VIEW IF EXISTS vista_estudiante_directorio;");
        DB::statement("DROP VIEW IF EXISTS vista_estudiante_integral;");
    }
};