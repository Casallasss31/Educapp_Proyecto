<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Identificar la columna del tipo de certificado
        $tipoCertificado = 'NULL';

        foreach ([
            'Nombre_Tipo_Certificado',
            'Nombre_Certificado',
            'Tipo_Certificado',
            'Nombre'
        ] as $columna) {
            if (Schema::hasColumn('tipo_certificado', $columna)) {
                $tipoCertificado = "tc.`{$columna}`";
                break;
            }
        }

        // Identificar la fecha de emision
        $fechaEmision = 'NULL';

        foreach ([
            'Fecha_Emision',
            'Fecha_Expedicion',
            'created_at'
        ] as $columna) {
            if (Schema::hasColumn('certificado', $columna)) {
                $fechaEmision = "c.`{$columna}`";
                break;
            }
        }

        // Vista 1: Emision de certificados
        DB::statement("
            CREATE OR REPLACE VIEW vista_certificado_detalle AS
            SELECT
                c.Id_Certificado AS certificado_id,
                {$tipoCertificado} AS tipo_certificado,
                CONCAT(u.Nombres, ' ', u.Apellidos)
                    AS estudiante_nombre_completo,
                {$fechaEmision} AS fecha_emision
            FROM certificado c
            LEFT JOIN tipo_certificado tc
                ON c.Id_Tipo_Certificado = tc.Id_Tipo_Certificado
            LEFT JOIN estudiante e
                ON c.Id_estudiante = e.id_estudiante
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario;
        ");

        // Vista 2: Demanda de tramites por estudiante
        DB::statement("
            CREATE OR REPLACE VIEW vista_certificado_conteo AS
            SELECT
                e.id_estudiante AS estudiante_id,
                CONCAT(u.Nombres, ' ', u.Apellidos)
                    AS estudiante_nombre_completo,
                COUNT(c.Id_Certificado)
                    AS total_certificados_solicitados
            FROM estudiante e
            LEFT JOIN usuarios u
                ON e.Id_usuario = u.Id_usuario
            LEFT JOIN certificado c
                ON c.Id_estudiante = e.id_estudiante
            GROUP BY
                e.id_estudiante,
                u.Nombres,
                u.Apellidos;
        ");

        // Vista 3: Historial documental general
        DB::statement("
            CREATE OR REPLACE VIEW vista_certificado_resumen AS
            SELECT
                Id_Certificado AS certificado_id,
                Id_estudiante AS estudiante_id,
                Id_Tipo_Certificado AS tipo_id
            FROM certificado
            ORDER BY Id_Certificado DESC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_certificado_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_certificado_conteo;");
        DB::statement("DROP VIEW IF EXISTS vista_certificado_detalle;");
    }
};