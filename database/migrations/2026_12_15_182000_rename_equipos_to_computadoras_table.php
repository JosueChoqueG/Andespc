<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('equipos') && !Schema::hasTable('computadoras')) {
            Schema::rename('equipos', 'computadoras');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('computadoras') && !Schema::hasTable('equipos')) {
            Schema::rename('computadoras', 'equipos');
        }
    }
};
