<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Detalle de calificaciones
        DB::statement("
            CREATE OR REPLACE VIEW vista_detalle_boletin_integral AS
            SELECT
                db.Id_detalle_boletin AS detalle_boletin_id,
                b.Id_Boletin AS boletin_id,
                CONCAT(u.Nombres, ' ', u.Apellidos)
                    AS estudiante_nombre_completo,
                m.Nombre_Materia AS materia_nombre,
                n.Valor_Nota AS nota_obtenida,
                b.Observacion AS observaciones_academicas
            FROM detalle_boletin db
            LEFT JOIN boletin b
                ON db.Id_boletin = b.Id_Boletin
            LEFT JOIN estudiante e
                ON b.Id_estudiante = e.id_estudiante
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario
            LEFT JOIN materia m
                ON b.Id_materia = m.Id_Materia
            LEFT JOIN nota n
                ON m.Id_nota = n.Id_Nota;
        ");

        // Vista 2: Analisis de desempeno por materia
        DB::statement("
            CREATE OR REPLACE VIEW vista_detalle_boletin_analisis AS
            SELECT
                m.Id_Materia AS materia_id,
                m.Nombre_Materia AS materia_nombre,
                COUNT(db.Id_detalle_boletin)
                    AS total_evaluaciones_registradas
            FROM detalle_boletin db
            LEFT JOIN boletin b
                ON db.Id_boletin = b.Id_Boletin
            LEFT JOIN materia m
                ON b.Id_materia = m.Id_Materia
            GROUP BY
                m.Id_Materia,
                m.Nombre_Materia;
        ");

        // Vista 3: Consolidado academico de auditoria
        DB::statement("
            CREATE OR REPLACE VIEW vista_detalle_boletin_resumen AS
            SELECT
                db.Id_detalle_boletin AS detalle_boletin_id,
                db.Id_boletin AS boletin_id,
                b.Id_materia AS materia_id,
                m.Id_nota AS nota_id
            FROM detalle_boletin db
            LEFT JOIN boletin b
                ON db.Id_boletin = b.Id_Boletin
            LEFT JOIN materia m
                ON b.Id_materia = m.Id_Materia
            ORDER BY db.Id_detalle_boletin ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_detalle_boletin_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_detalle_boletin_analisis;");
        DB::statement("DROP VIEW IF EXISTS vista_detalle_boletin_integral;");
    }
};