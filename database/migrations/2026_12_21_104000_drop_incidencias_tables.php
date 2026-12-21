<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('incidencias');
        Schema::dropIfExists('estados_incidencia');
        Schema::dropIfExists('prioridades');
        Schema::dropIfExists('tipos_incidencia');
        Schema::dropIfExists('modulos');
    }

    public function down(): void
    {
        // El módulo de incidencias y sus catálogos fueron eliminados.
    }
};
