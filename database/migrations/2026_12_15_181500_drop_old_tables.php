<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('mantenimiento_termica_old');
        Schema::dropIfExists('mantenimiento_pc_old');
        Schema::dropIfExists('mantenimiento_impresora_old');
        Schema::dropIfExists('mantenimiento_contabillete_old');
        Schema::dropIfExists('termicas_old');
    }

    public function down(): void
    {
        // Las tablas *_old fueron eliminadas tras respaldo de la base de datos.
    }
};
