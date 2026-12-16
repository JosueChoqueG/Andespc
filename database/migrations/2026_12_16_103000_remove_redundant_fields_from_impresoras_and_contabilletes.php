<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Asegurar que todos los registros tengan marca_id y modelo_id
        DB::statement("
            UPDATE impresoras i
            INNER JOIN marcas m ON i.marca_impresora = m.nombre_marca
            SET i.marca_id = m.id
            WHERE i.marca_id IS NULL
        ");

        DB::statement("
            UPDATE impresoras i
            INNER JOIN modelos mo ON i.modelo_impresora = mo.nombre_modelo
            INNER JOIN marcas m ON mo.marca_id = m.id
            SET i.modelo_id = mo.id
            WHERE i.modelo_id IS NULL
        ");

        // Similar para contabilletes
        DB::statement("
            UPDATE contabilletes c
            INNER JOIN marcas m ON c.marca_contabilletes = m.nombre_marca
            SET c.marca_id = m.id
            WHERE c.marca_id IS NULL
        ");

        DB::statement("
            UPDATE contabilletes c
            INNER JOIN modelos mo ON c.modelo_contabilletes = mo.nombre_modelo
            INNER JOIN marcas m ON mo.marca_id = m.id
            SET c.modelo_id = mo.id
            WHERE c.modelo_id IS NULL
        ");

        // Ahora eliminar campos redundantes
        Schema::table('impresoras', function (Blueprint $table) {
            $table->dropColumn(['marca_impresora', 'modelo_impresora']);
        });

        Schema::table('contabilletes', function (Blueprint $table) {
            $table->dropColumn(['marca_contabilletes', 'modelo_contabilletes']);
        });
    }

    public function down(): void
    {
        Schema::table('impresoras', function (Blueprint $table) {
            $table->string('marca_impresora', 50)->nullable();
            $table->string('modelo_impresora', 50)->nullable();
        });

        Schema::table('contabilletes', function (Blueprint $table) {
            $table->string('marca_contabilletes', 50)->nullable();
            $table->string('modelo_contabilletes', 50)->nullable();
        });
    }
};
