<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->string('mantenible_type', 50);
            $table->unsignedBigInteger('mantenible_id');
            $table->foreignId('tecnico_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tipo_mantenimiento', ['Preventivo', 'Correctivo']);
            $table->date('fecha_mantenimiento');
            $table->text('descripcion_mantenimiento');
            $table->text('fallas_detectadas')->nullable();
            $table->text('soluciones_aplicadas')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['mantenible_type', 'mantenible_id'], 'idx_mantenible');
            $table->index('fecha_mantenimiento');
            $table->index('tipo_mantenimiento');
        });

        // Migrar mantenimiento_pc
        DB::statement("
            INSERT INTO mantenimientos 
            (mantenible_type, mantenible_id, tecnico_id, tipo_mantenimiento, 
             fecha_mantenimiento, descripcion_mantenimiento, 
             fallas_detectadas, soluciones_aplicadas, observaciones, 
             created_at, updated_at)
            SELECT 
                'equipo',
                equipo_id,
                user_id,
                tipo_mantenimiento,
                fecha_mantenimiento,
                descripcion_mantenimiento,
                fallas_encontradas,
                soluciones_aplicadas,
                observaciones,
                created_at,
                updated_at
            FROM mantenimiento_pc
        ");

        // Migrar mantenimiento_impresora
        DB::statement("
            INSERT INTO mantenimientos 
            (mantenible_type, mantenible_id, tipo_mantenimiento, 
             fecha_mantenimiento, descripcion_mantenimiento, 
             fallas_detectadas, soluciones_aplicadas, observaciones,
             created_at, updated_at)
            SELECT 
                'impresora',
                impresora_id,
                tipo_mantenimiento,
                fecha_mantenimiento,
                descripcion_mantenimiento,
                fallas_detectadas,
                fallas_solucion,
                COALESCE(observacion_mantenimiento, observacion_general),
                created_at,
                updated_at
            FROM mantenimiento_impresora
        ");

        // Migrar mantenimiento_contabillete
        DB::statement("
            INSERT INTO mantenimientos 
            (mantenible_type, mantenible_id, tipo_mantenimiento, 
             fecha_mantenimiento, descripcion_mantenimiento, 
             fallas_detectadas, soluciones_aplicadas, observaciones,
             created_at, updated_at)
            SELECT 
                'contabillete',
                contabillete_id,
                tipo_mantenimiento,
                fecha_mantenimiento,
                descripcion_mantenimiento,
                fallas_detectadas,
                fallas_solucion,
                COALESCE(observacion_mantenimiento, observacion_general),
                created_at,
                updated_at
            FROM mantenimiento_contabillete
        ");

        // Migrar mantenimiento_termica
        DB::statement("
            INSERT INTO mantenimientos 
            (mantenible_type, mantenible_id, tipo_mantenimiento, 
             fecha_mantenimiento, descripcion_mantenimiento, 
             fallas_detectadas, soluciones_aplicadas, observaciones,
             created_at, updated_at)
            SELECT 
                'termica',
                termica_id,
                tipo_mantenimiento,
                fecha_mantenimiento,
                descripcion_mantenimiento,
                fallas_detectadas,
                fallas_solucion,
                COALESCE(observacion_mantenimiento, observacion_general),
                created_at,
                updated_at
            FROM mantenimiento_termica
        ");

        // Renombrar tablas antiguas
        Schema::rename('mantenimiento_pc', 'mantenimiento_pc_old');
        Schema::rename('mantenimiento_impresora', 'mantenimiento_impresora_old');
        Schema::rename('mantenimiento_contabillete', 'mantenimiento_contabillete_old');
        Schema::rename('mantenimiento_termica', 'mantenimiento_termica_old');
    }

    public function down(): void
    {
        Schema::rename('mantenimiento_pc_old', 'mantenimiento_pc');
        Schema::rename('mantenimiento_impresora_old', 'mantenimiento_impresora');
        Schema::rename('mantenimiento_contabillete_old', 'mantenimiento_contabillete');
        Schema::rename('mantenimiento_termica_old', 'mantenimiento_termica');
        Schema::dropIfExists('mantenimientos');
    }
};
