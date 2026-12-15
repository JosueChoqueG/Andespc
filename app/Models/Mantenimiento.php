<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Mantenimiento extends Model
{
    use HasFactory;

    protected $table = 'mantenimientos';

    protected $fillable = [
        'mantenible_type',
        'mantenible_id',
        'tecnico_id',
        'tipo_mantenimiento',
        'fecha_mantenimiento',
        'descripcion_mantenimiento',
        'fallas_detectadas',
        'soluciones_aplicadas',
        'observaciones',
    ];

    protected $casts = [
        'fecha_mantenimiento' => 'date',
    ];

    public const TIPOS = ['Preventivo', 'Correctivo'];

    public const MANTENIBLE_TYPES = [
        'equipo' => 'Computadora',
        'impresora' => 'Impresora',
        'contabillete' => 'Contabillete',
    ];

    public function mantenible(): MorphTo
    {
        return $this->morphTo();
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }
}
