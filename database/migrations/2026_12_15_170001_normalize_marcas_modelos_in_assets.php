<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('impresoras', 'marca_id')) {
            Schema::table('impresoras', function (Blueprint $table) {
                $table->unsignedBigInteger('marca_id')->nullable()->after('marca_impresora');
                $table->unsignedBigInteger('modelo_id')->nullable()->after('modelo_impresora');

                $table->foreign('marca_id')->references('id')->on('marcas')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('modelo_id')->references('id')->on('modelos')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (!Schema::hasColumn('contabilletes', 'marca_id')) {
            Schema::table('contabilletes', function (Blueprint $table) {
                $table->unsignedBigInteger('marca_id')->nullable()->after('marca_contabilletes');
                $table->unsignedBigInteger('modelo_id')->nullable()->after('modelo_contabilletes');

                $table->foreign('marca_id')->references('id')->on('marcas')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('modelo_id')->references('id')->on('modelos')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        // Poblar marcas y modelos desde impresoras
        $this->syncAssetBrandsAndModels('impresoras', 'marca_impresora', 'modelo_impresora');

        // Poblar marcas y modelos desde contabilletes
        $this->syncAssetBrandsAndModels('contabilletes', 'marca_contabilletes', 'modelo_contabilletes');
    }

    private function syncAssetBrandsAndModels(string $table, string $brandCol, string $modelCol): void
    {
        $rows = DB::table($table)->select('id', $brandCol, $modelCol)->get();

        foreach ($rows as $row) {
            $brandName = trim((string) ($row->{$brandCol} ?? ''));
            $modelName = trim((string) ($row->{$modelCol} ?? ''));

            $marcaId = null;
            if ($brandName !== '') {
                $marca = DB::table('marcas')->whereRaw('LOWER(nombre_marca) = ?', [mb_strtolower($brandName)])->first();
                if ($marca) {
                    $marcaId = $marca->id;
                } else {
                    $marcaId = DB::table('marcas')->insertGetId([
                        'nombre_marca' => $brandName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $modeloId = null;
            if ($modelName !== '' && $marcaId !== null) {
                $modelo = DB::table('modelos')
                    ->where('marca_id', $marcaId)
                    ->whereRaw('LOWER(nombre_modelo) = ?', [mb_strtolower($modelName)])
                    ->first();

                if ($modelo) {
                    $modeloId = $modelo->id;
                } else {
                    $modeloId = DB::table('modelos')->insertGetId([
                        'marca_id' => $marcaId,
                        'nombre_modelo' => $modelName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            if ($marcaId !== null || $modeloId !== null) {
                DB::table($table)->where('id', $row->id)->update([
                    'marca_id' => $marcaId,
                    'modelo_id' => $modeloId,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('impresoras', function (Blueprint $table) {
            $table->dropForeign(['marca_id']);
            $table->dropForeign(['modelo_id']);
            $table->dropColumn(['marca_id', 'modelo_id']);
        });

        Schema::table('contabilletes', function (Blueprint $table) {
            $table->dropForeign(['marca_id']);
            $table->dropForeign(['modelo_id']);
            $table->dropColumn(['marca_id', 'modelo_id']);
        });
    }
};
