<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Expandir enum de tipo_conexion
        DB::statement("
            ALTER TABLE impresoras 
            MODIFY tipo_conexion ENUM('USB','WIFI','ETHERNET','WIFI-DIRECT','SERIAL','WI-FI','BLUETOOTH') 
            DEFAULT 'ETHERNET'
        ");

        // Migrar datos de termicas a impresoras
        $termicas = DB::table('termicas')->get();
        
        $mapping = []; // Para mapear IDs antiguos a nuevos
        
        foreach ($termicas as $termica) {
            $nuevoId = DB::table('impresoras')->insertGetId([
                'oficina_id' => $termica->oficina_id,
                'tipo_impresora' => 'Térmica POS',
                'marca_impresora' => $termica->marca_termica,
                'modelo_impresora' => $termica->modelo_termica,
                'fecha_adquisicion' => $termica->fecha_adquisicion,
                'serie_impresora' => $termica->serie_termica,
                'responsable_id' => $termica->responsable_id,
                'tipo_conexion' => $termica->tipo_conexion,
                'nombre_host' => $termica->nombre_host,
                'direccion_ip' => $termica->direccion_ip,
                'estado_impresora' => $termica->estado_termica,
                'velocidad_impresion' => $termica->velocidad_impresion,
                'modelo_consumible' => $termica->modelo_consumible,
                'tipo_consumible' => $termica->tipo_consumible,
                'cantidad_impresion' => $termica->cantidad_impresion,
                'capacidad_impresion' => $termica->capacidad_impresion,
                'cantidad_mantenimientos' => 0,
                'cantidad_fallos' => 0,
                'created_at' => $termica->created_at,
                'updated_at' => $termica->updated_at,
            ]);

            $mapping[$termica->id] = $nuevoId;
        }

        // Actualizar referencias en mantenimientos
        foreach ($mapping as $oldId => $newId) {
            DB::table('mantenimientos')
                ->where('mantenible_type', 'termica')
                ->where('mantenible_id', $oldId)
                ->update([
                    'mantenible_type' => 'impresora',
                    'mantenible_id' => $newId
                ]);
        }

        // Renombrar tabla termicas
        Schema::rename('termicas', 'termicas_old');
    }

    public function down(): void
    {
        throw new \Exception('Esta migración no es reversible automáticamente. Restaurar desde backup.');
    }
};