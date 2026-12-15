<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->unsignedBigInteger('agencia_id')->nullable()->after('agencia');
            $table->unsignedBigInteger('oficina_id')->nullable()->after('sub_agencia');
        });

        // Migrar agencia (texto) a agencia_id (FK)
        DB::statement("
            UPDATE incidencias i
            INNER JOIN agencias a ON i.agencia = a.nombre_agencia
            SET i.agencia_id = a.id
        ");

        // Migrar sub_agencia (texto) a oficina_id (FK)
        DB::statement("
            UPDATE incidencias i
            INNER JOIN oficinas o ON i.sub_agencia = o.nombre_oficina
            SET i.oficina_id = o.id
        ");

        // Agregar FK
        Schema::table('incidencias', function (Blueprint $table) {
            $table->foreign('agencia_id')
                ->references('id')
                ->on('agencias')
                ->nullOnDelete();
                
            $table->foreign('oficina_id')
                ->references('id')
                ->on('oficinas')
                ->nullOnDelete();
        });

        // Agregar índices
        Schema::table('incidencias', function (Blueprint $table) {
            $table->index('estado');
            $table->index('prioridad');
            $table->index('created_at');
            $table->index(['agencia_id', 'oficina_id']);
        });
    }

    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->dropForeign(['agencia_id']);
            $table->dropForeign(['oficina_id']);
            $table->dropColumn(['agencia_id', 'oficina_id']);
            $table->dropIndex(['estado', 'prioridad', 'created_at', 'agencia_id', 'oficina_id']);
        });
    }
};