<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Escala de calificacion
        DB::statement("
            CREATE OR REPLACE VIEW vista_nota_catalogo AS
            SELECT
                Id_Nota AS nota_id,
                Valor_Nota AS nota_calificacion,
                Nombre_Nota AS nota_clasificacion
            FROM nota;
        ");

        // Vista 2: Distribucion de rendimiento en boletines
        DB::statement("
            CREATE OR REPLACE VIEW vista_nota_distribucion AS
            SELECT
                n.Id_Nota AS nota_id,
                n.Valor_Nota AS nota_calificacion,
                n.Nombre_Nota AS nota_clasificacion,
                COUNT(db.Id_detalle_boletin) AS total_registros_asociados
            FROM nota n
            LEFT JOIN materia m
                ON m.Id_nota = n.Id_Nota
            LEFT JOIN boletin b
                ON b.Id_materia = m.Id_Materia
            LEFT JOIN detalle_boletin db
                ON db.Id_boletin = b.Id_Boletin
            GROUP BY
                n.Id_Nota,
                n.Valor_Nota,
                n.Nombre_Nota;
        ");

        // Vista 3: Historial analitico general
        DB::statement("
            CREATE OR REPLACE VIEW vista_nota_resumen AS
            SELECT
                Id_Nota AS nota_id,
                Valor_Nota AS nota_calificacion,
                Nombre_Nota AS nota_clasificacion
            FROM nota
            ORDER BY Id_Nota ASC;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_nota_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_nota_distribucion;");
        DB::statement("DROP VIEW IF EXISTS vista_nota_catalogo;");
    }
};