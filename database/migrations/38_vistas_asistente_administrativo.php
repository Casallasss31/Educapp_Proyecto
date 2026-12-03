<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vista 1: Perfil de asistencia administrativa
        DB::statement("
            CREATE OR REPLACE VIEW vista_asistente_perfil AS
            SELECT
                aa.Id_Asistente_Administrativo AS asistente_id,
                u.Id_usuario AS usuario_id,
                u.Nombres AS asistente_nombre,
                u.Apellidos AS asistente_apellido,
                u.Correo AS asistente_correo,
                u.Numero_Telefono AS asistente_telefono
            FROM asistente_administrativo aa
            LEFT JOIN usuarios u
                ON aa.Id_usuario = u.Id_usuario;
        ");

        // Vista 2: Control operativo de personal de apoyo
        DB::statement("
            CREATE OR REPLACE VIEW vista_asistente_operativo AS
            SELECT
                aa.Id_Asistente_Administrativo AS asistente_id,
                CONCAT(u.Nombres, ' ', u.Apellidos) AS nombre_completo,
                u.Correo AS correo
            FROM asistente_administrativo aa
            LEFT JOIN usuarios u
                ON aa.Id_usuario = u.Id_usuario;
        ");

        // Vista 3: Resumen general
        DB::statement("
            CREATE OR REPLACE VIEW vista_asistente_resumen AS
            SELECT
                Id_Asistente_Administrativo AS asistente_id,
                Id_usuario AS usuario_id
            FROM asistente_administrativo;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vista_asistente_resumen;");
        DB::statement("DROP VIEW IF EXISTS vista_asistente_operativo;");
        DB::statement("DROP VIEW IF EXISTS vista_asistente_perfil;");
    }
};