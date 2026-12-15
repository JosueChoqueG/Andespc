<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar datos huérfanos en incidencias.atendido_por
        $orphanRecords = DB::table('incidencias')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('users')
                    ->whereColumn('users.id', 'incidencias.atendido_por');
            })
            ->count();

        if ($orphanRecords > 0) {
            throw new \Exception("Hay {$orphanRecords} incidencias con atendido_por inválido. Corregir antes de continuar.");
        }

        Schema::table('incidencias', function (Blueprint $table) {
            $table->foreign('atendido_por')
                ->references('id')
                ->on('users')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });

        Schema::table('servicios_internet', function (Blueprint $table) {
            $table->foreign('oficina_id')
                ->references('id')
                ->on('oficinas')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->dropForeign(['atendido_por']);
        });

        Schema::table('servicios_internet', function (Blueprint $table) {
            $table->dropForeign(['oficina_id']);
        });
    }
};
