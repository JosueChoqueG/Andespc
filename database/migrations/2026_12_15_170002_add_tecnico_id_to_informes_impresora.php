<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informes_impresora', function (Blueprint $table) {
            $table->unsignedBigInteger('tecnico_id')->nullable()->after('tecnico_nombre');
            $table->foreign('tecnico_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
        });

        // Quitar el valor por defecto hardcodeado en tecnico_nombre
        DB::statement("ALTER TABLE informes_impresora MODIFY tecnico_nombre VARCHAR(255) NULL DEFAULT NULL");

        // Intentar mapear tecnico_nombre existente a users.id
        DB::statement("
            UPDATE informes_impresora ii
            INNER JOIN users u ON LOWER(TRIM(ii.tecnico_nombre)) = LOWER(TRIM(u.name))
            SET ii.tecnico_id = u.id
        ");
    }

    public function down(): void
    {
        Schema::table('informes_impresora', function (Blueprint $table) {
            $table->dropForeign(['tecnico_id']);
            $table->dropColumn('tecnico_id');
        });
    }
};
