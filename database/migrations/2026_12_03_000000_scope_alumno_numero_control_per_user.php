<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('alumnos', 'id')) {
            return;
        }

        if (! $this->hasIndex('alumno_grupo', 'alumno_grupo_group_id_migration_index')) {
            Schema::table('alumno_grupo', function (Blueprint $table) {
                $table->index('grupo_id', 'alumno_grupo_group_id_migration_index');
            });
        }
        $this->dropForeignKeyIfExists('alumno_grupo', 'alumno_grupo_alumno_numero_control_foreign');
        $this->dropIndexIfExists('alumno_grupo', 'alumno_grupo_grupo_id_alumno_numero_control_unique');
        $this->dropForeignKeyIfExists('asistencia_detalles', 'asistencia_detalles_alumno_id_foreign');
        $this->dropForeignKeyIfExists('ponderacion_actividades', 'ponderacion_actividades_alumno_id_foreign');
        if (! $this->hasIndex('alumnos', 'alumnos_user_id_numero_control_unique')) {
            Schema::table('alumnos', function (Blueprint $table) {
                $table->unique(['user_id', 'numero_control']);
            });
        }
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropPrimary();
            $table->id()->first();
        });

        Schema::table('alumno_grupo', function (Blueprint $table) {
            $table->unsignedBigInteger('alumno_id_new')->nullable();
        });
        DB::table('alumno_grupo')
            ->join('alumnos', 'alumnos.numero_control', '=', 'alumno_grupo.alumno_numero_control')
            ->update(['alumno_id_new' => DB::raw('alumnos.id')]);

        Schema::table('asistencia_detalles', function (Blueprint $table) {
            $table->unsignedBigInteger('alumno_id_new')->nullable();
        });
        DB::table('asistencia_detalles')
            ->join('alumnos', 'alumnos.numero_control', '=', 'asistencia_detalles.alumno_id')
            ->update(['alumno_id_new' => DB::raw('alumnos.id')]);

        Schema::table('ponderacion_actividades', function (Blueprint $table) {
            $table->unsignedBigInteger('alumno_id_new')->nullable();
        });
        DB::table('ponderacion_actividades')
            ->join('alumnos', 'alumnos.numero_control', '=', 'ponderacion_actividades.alumno_id')
            ->update(['alumno_id_new' => DB::raw('alumnos.id')]);

        Schema::table('alumno_grupo', function (Blueprint $table) {
            $table->dropColumn('alumno_numero_control');
            $table->renameColumn('alumno_id_new', 'alumno_id');
            $table->foreign('alumno_id')->references('id')->on('alumnos')->cascadeOnDelete();
            $table->unique(['grupo_id', 'alumno_id']);
        });
        Schema::table('asistencia_detalles', function (Blueprint $table) {
            $table->dropColumn('alumno_id');
            $table->renameColumn('alumno_id_new', 'alumno_id');
            $table->foreign('alumno_id')->references('id')->on('alumnos')->cascadeOnDelete();
        });
        Schema::table('ponderacion_actividades', function (Blueprint $table) {
            $table->dropColumn('alumno_id');
            $table->renameColumn('alumno_id_new', 'alumno_id');
            $table->foreign('alumno_id')->references('id')->on('alumnos')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('alumnos', 'id')) {
            return;
        }

        $duplicateNumberControl = DB::table('alumnos')
            ->select('numero_control')
            ->groupBy('numero_control')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicateNumberControl) {
            throw new RuntimeException('Cannot restore globally unique numero_control while duplicate values exist.');
        }

        Schema::table('alumno_grupo', function (Blueprint $table) {
            $table->dropForeign('alumno_grupo_alumno_id_foreign');
            $table->dropUnique('alumno_grupo_grupo_id_alumno_id_unique');
            $table->string('alumno_numero_control_new')->nullable();
        });
        Schema::table('asistencia_detalles', function (Blueprint $table) {
            $table->dropForeign('asistencia_detalles_alumno_id_foreign');
            $table->string('alumno_numero_control_new')->nullable();
        });
        Schema::table('ponderacion_actividades', function (Blueprint $table) {
            $table->dropForeign('ponderacion_actividades_alumno_id_foreign');
            $table->string('alumno_numero_control_new')->nullable();
        });

        DB::table('alumno_grupo')
            ->join('alumnos', 'alumnos.id', '=', 'alumno_grupo.alumno_id')
            ->update(['alumno_numero_control_new' => DB::raw('alumnos.numero_control')]);
        DB::table('asistencia_detalles')
            ->join('alumnos', 'alumnos.id', '=', 'asistencia_detalles.alumno_id')
            ->update(['alumno_numero_control_new' => DB::raw('alumnos.numero_control')]);
        DB::table('ponderacion_actividades')
            ->join('alumnos', 'alumnos.id', '=', 'ponderacion_actividades.alumno_id')
            ->update(['alumno_numero_control_new' => DB::raw('alumnos.numero_control')]);

        Schema::table('alumno_grupo', function (Blueprint $table) {
            $table->dropColumn('alumno_id');
            $table->renameColumn('alumno_numero_control_new', 'alumno_numero_control');
            $table->foreign('alumno_numero_control')
                ->references('numero_control')->on('alumnos')->cascadeOnDelete();
            $table->unique(['grupo_id', 'alumno_numero_control']);
        });
        Schema::table('asistencia_detalles', function (Blueprint $table) {
            $table->dropColumn('alumno_id');
            $table->renameColumn('alumno_numero_control_new', 'alumno_id');
            $table->foreign('alumno_id')
                ->references('numero_control')->on('alumnos')->cascadeOnDelete();
        });
        Schema::table('ponderacion_actividades', function (Blueprint $table) {
            $table->dropColumn('alumno_id');
            $table->renameColumn('alumno_numero_control_new', 'alumno_id');
            $table->foreign('alumno_id')
                ->references('numero_control')->on('alumnos')->cascadeOnDelete();
        });

        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropPrimary();
            $table->dropColumn('id');
            $table->primary('numero_control');
        });
    }

    private function hasIndex(string $tableName, string $indexName): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::connection()->getDatabaseName())
            ->where('TABLE_NAME', $tableName)
            ->where('INDEX_NAME', $indexName)
            ->exists();
    }

    private function dropIndexIfExists(string $tableName, string $indexName): void
    {
        if ($this->hasIndex($tableName, $indexName)) {
            Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                $table->dropUnique($indexName);
            });
        }
    }

    private function dropForeignKeyIfExists(string $tableName, string $constraintName): void
    {
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::connection()->getDatabaseName())
            ->where('TABLE_NAME', $tableName)
            ->where('CONSTRAINT_NAME', $constraintName)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if ($exists) {
            Schema::table($tableName, function (Blueprint $table) use ($constraintName) {
                $table->dropForeign($constraintName);
            });
        }
    }
};
