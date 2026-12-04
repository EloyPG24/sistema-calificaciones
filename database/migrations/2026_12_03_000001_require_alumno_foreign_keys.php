<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (['alumno_grupo', 'asistencia_detalles', 'ponderacion_actividades'] as $tableName) {
            if (DB::table($tableName)->whereNull('alumno_id')->exists()) {
                throw new RuntimeException("Cannot enforce alumno_id on {$tableName}: null references exist.");
            }
        }

        foreach (['alumno_grupo', 'asistencia_detalles', 'ponderacion_actividades'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('alumno_id')->nullable(false)->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (['alumno_grupo', 'asistencia_detalles', 'ponderacion_actividades'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('alumno_id')->nullable()->change();
            });
        }
    }
};
