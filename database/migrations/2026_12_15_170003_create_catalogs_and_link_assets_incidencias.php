<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tablas catálogo
        foreach (['estados_activo' => 50, 'prioridades' => 50, 'estados_incidencia' => 50, 'tipos_incidencia' => 100, 'modulos' => 100] as $tbl => $len) {
            if (!Schema::hasTable($tbl)) {
                Schema::create($tbl, function (Blueprint $table) use ($len) {
                    $table->tinyIncrements('id');
                    $table->string('nombre', $len)->unique();
                    $table->timestamps();
                });
            }
        }

        // 2. Poblar estados_activo desde equipos, impresoras y contabilletes
        $estadosActivo = collect()
            ->merge(DB::table('equipos')->distinct()->pluck('estado_equipo'))
            ->merge(DB::table('impresoras')->distinct()->pluck('estado_impresora'))
            ->merge(DB::table('contabilletes')->distinct()->pluck('estado_contabilletes'))
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '')
            ->unique()
            ->values();

        foreach ($estadosActivo as $nombre) {
            DB::table('estados_activo')->insertOrIgnore([
                'nombre' => $nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Agregar estado_activo_id a equipos, impresoras, contabilletes
        foreach (['equipos' => 'estado_equipo', 'impresoras' => 'estado_impresora', 'contabilletes' => 'estado_contabilletes'] as $tableName => $colName) {
            if (!Schema::hasColumn($tableName, 'estado_activo_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($colName) {
                    $table->unsignedTinyInteger('estado_activo_id')->nullable()->after($colName);
                    $table->foreign('estado_activo_id')->references('id')->on('estados_activo')->nullOnDelete()->cascadeOnUpdate();
                });
            }

            DB::statement("
                UPDATE {$tableName} t
                INNER JOIN estados_activo ea ON TRIM(t.{$colName}) = ea.nombre
                SET t.estado_activo_id = ea.id
            ");
        }

        // 3. Poblar catálogos de incidencias
        $this->seedCatalogFromColumn('prioridades', 'incidencias', 'prioridad');
        $this->seedCatalogFromColumn('estados_incidencia', 'incidencias', 'estado');
        $this->seedCatalogFromColumn('tipos_incidencia', 'incidencias', 'tipo');
        $this->seedCatalogFromColumn('modulos', 'incidencias', 'modulo');

        // 4. Agregar FKs de catálogos y relación polimórfica a incidencias
        Schema::table('incidencias', function (Blueprint $table) {
            $table->unsignedTinyInteger('prioridad_id')->nullable()->after('prioridad');
            $table->unsignedTinyInteger('estado_incidencia_id')->nullable()->after('estado');
            $table->unsignedTinyInteger('tipo_incidencia_id')->nullable()->after('tipo');
            $table->unsignedTinyInteger('modulo_id')->nullable()->after('modulo');

            $table->string('afectado_type', 50)->nullable()->after('oficina_id');
            $table->unsignedBigInteger('afectado_id')->nullable()->after('afectado_type');

            $table->foreign('prioridad_id')->references('id')->on('prioridades')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('estado_incidencia_id')->references('id')->on('estados_incidencia')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('tipo_incidencia_id')->references('id')->on('tipos_incidencia')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('modulo_id')->references('id')->on('modulos')->nullOnDelete()->cascadeOnUpdate();

            $table->index(['afectado_type', 'afectado_id'], 'idx_incidencias_afectado');
        });

        DB::statement("UPDATE incidencias i INNER JOIN prioridades p ON TRIM(i.prioridad) = p.nombre SET i.prioridad_id = p.id");
        DB::statement("UPDATE incidencias i INNER JOIN estados_incidencia ei ON TRIM(i.estado) = ei.nombre SET i.estado_incidencia_id = ei.id");
        DB::statement("UPDATE incidencias i INNER JOIN tipos_incidencia ti ON TRIM(i.tipo) = ti.nombre SET i.tipo_incidencia_id = ti.id");
        DB::statement("UPDATE incidencias i INNER JOIN modulos m ON TRIM(i.modulo) = m.nombre SET i.modulo_id = m.id");
    }

    private function seedCatalogFromColumn(string $catalogTable, string $sourceTable, string $sourceCol): void
    {
        $values = DB::table($sourceTable)
            ->distinct()
            ->pluck($sourceCol)
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '')
            ->unique()
            ->values();

        foreach ($values as $nombre) {
            DB::table($catalogTable)->insertOrIgnore([
                'nombre' => $nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->dropForeign(['prioridad_id']);
            $table->dropForeign(['estado_incidencia_id']);
            $table->dropForeign(['tipo_incidencia_id']);
            $table->dropForeign(['modulo_id']);
            $table->dropIndex('idx_incidencias_afectado');
            $table->dropColumn([
                'prioridad_id',
                'estado_incidencia_id',
                'tipo_incidencia_id',
                'modulo_id',
                'afectado_type',
                'afectado_id',
            ]);
        });

        foreach (['equipos', 'impresoras', 'contabilletes'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['estado_activo_id']);
                $table->dropColumn('estado_activo_id');
            });
        }

        Schema::dropIfExists('modulos');
        Schema::dropIfExists('tipos_incidencia');
        Schema::dropIfExists('estados_incidencia');
        Schema::dropIfExists('prioridades');
        Schema::dropIfExists('estados_activo');
    }
};
