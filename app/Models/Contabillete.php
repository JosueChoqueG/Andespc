<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contabillete extends Model
{
    use HasFactory;

    protected $table = 'contabilletes';

    protected $fillable = [
        'oficina_id',
        'tipo_contabilletes',
        'marca_id',
        'modelo_id',
        'fecha_adquisicion',
        'serie_contabilletes',
        'responsable_id',
        'velocidad_contabilletes',
        'capacidad_tolva',
        'capacidad_bandeja',
        'tipo_deteccion',
        'pantalla_contabilletes',
        'estado_contabilletes',
        'estado_activo_id',
    ];

    protected $casts = [
        'id' => 'integer',
        'oficina_id' => 'integer',
        'marca_id' => 'integer',
        'modelo_id' => 'integer',
        'responsable_id' => 'integer',
        'estado_activo_id' => 'integer',
        'fecha_adquisicion' => 'date',
        'capacidad_tolva' => 'integer',
        'capacidad_bandeja' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Constantes para los ENUMs
    const ESTADO_CONTABILLETE = [
        'Operativo', 'Operativo con Observacion', 'En mantenimiento', 'Fuera de servicio', 'Baja'
    ];

    // Relaciones
    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_id');
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class, 'modelo_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Responsable::class, 'responsable_id');
    }

    public function mantenimientos(): HasMany
    {
        return $this->hasMany(Mantenimiento::class, 'mantenible_id')
            ->where('mantenible_type', 'contabillete')
            ->orderBy('fecha_mantenimiento', 'desc');
    }

    public function getMarcaContabilletesAttribute(): string
    {
        return $this->marca?->nombre_marca ?? 'N/A';
    }

    public function getModeloContabilletesAttribute(): string
    {
        return $this->modelo?->nombre_modelo ?? 'N/A';
    }

    // Scopes para búsquedas comunes
    public function scopeActivos($query)
    {
        return $query->whereIn('estado_contabilletes', ['Operativo', 'Operativo con Observacion', 'En mantenimiento']);
    }

    public function scopeOperativos($query)
    {
        return $query->where('estado_contabilletes', 'Operativo');
    }

    public function scopeDeBaja($query)
    {
        return $query->where('estado_contabilletes', 'Baja');
    }

    public function scopePorOficina($query, $oficinaId)
    {
        return $query->where('oficina_id', $oficinaId);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado_contabilletes', $estado);
    }

    // Métodos útiles
    public function isActivo(): bool
    {
        return in_array($this->estado_contabilletes, ['Operativo', 'Operativo con Observacion', 'En mantenimiento']);
    }

    public function isOptimo(): bool
    {
        return $this->estado_contabilletes === 'Operativo';
    }

    public function isDeBaja(): bool
    {
        return $this->estado_contabilletes === 'Baja';
    }

    public function ultimoMantenimiento()
    {
        return $this->hasOne(Mantenimiento::class, 'mantenible_id')
            ->where('mantenible_type', 'contabillete')
            ->latestOfMany('fecha_mantenimiento');
    }

    // Accessor para mostrar estado en español
    public function getEstadoTextoAttribute(): string
    {
        return $this->estado_contabilletes ?? 'N/A';
    }
}
