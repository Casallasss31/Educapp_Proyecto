<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Perfil del acudiente
        DB::statement("
            CREATE OR REPLACE VIEW vista_acudiente_perfil AS
            SELECT
                a.id_acudiente AS acudiente_id,
                u.Id_usuario AS usuario_id,
                u.Nombres AS acudiente_nombre,
                u.Apellidos AS acudiente_apellido,
                u.Correo AS acudiente_correo,
                u.Numero_Telefono AS acudiente_telefono
            FROM acudiente a
            LEFT JOIN usuarios u
                ON a.Id_usuario = u.Id_usuario;
        ");

        // Vista 2: Vinculo estudiantil
        DB::statement("
            CREATE OR REPLACE VIEW vista_acudiente_estudiantes AS
            SELECT
                a.id_acudiente AS acudiente_id,
                e.id_estudiante AS estudiante_id,
                us.Nombres AS estudiante_nombre,
                us.Apellidos AS estudiante_apellido
            FROM acudiente a
            LEFT JOIN estudiante e
                ON e.id_acudiente = a.id_acudiente
            LEFT JOIN usuarios us
                ON e.Id_usuario = us.Id_usuario;
        ");

        // Vista 3: Conteo de estudiantes por acudiente
        DB::statement("
            CREATE OR REPLACE VIEW vista_acudiente_control AS
            SELECT
                a.id_acudiente AS acudiente_id,
                COUNT(e.id_estudiante) AS total_estudiantes_a_cargo
            FROM acudiente a
            LEFT JOIN estudiante e
                ON e.id_acudiente = a.id_acudiente
            GROUP BY a.id_acudiente;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_acudiente_control;");
        DB::statement("DROP VIEW IF EXISTS vista_acudiente_estudiantes;");
        DB::statement("DROP VIEW IF EXISTS vista_acudiente_perfil;");
    }
};