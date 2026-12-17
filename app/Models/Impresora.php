<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Impresora extends Model
{
    use HasFactory;

    protected $table = 'impresoras';

    protected $fillable = [
        'oficina_id',
        'tipo_impresora',
        'marca_id',
        'modelo_id',
        'fecha_adquisicion',
        'serie_impresora',
        'responsable_id',
        'tipo_conexion',
        'nombre_host',
        'direccion_ip',
        'estado_impresora',
        'estado_activo_id',
        'velocidad_impresion',
        'modelo_consumible',
        'tipo_consumible',
        'cantidad_impresion',
        'capacidad_impresion',
        'cantidad_escaneo',
        'cantidad_mantenimientos',
        'cantidad_fallos'
    ];

    protected $casts = [
        'id' => 'integer',
        'oficina_id' => 'integer',
        'marca_id' => 'integer',
        'modelo_id' => 'integer',
        'responsable_id' => 'integer',
        'estado_activo_id' => 'integer',
        'fecha_adquisicion' => 'date',
        'cantidad_impresion' => 'integer',
        'capacidad_impresion' => 'integer',
        'cantidad_escaneo' => 'integer',
        'cantidad_mantenimientos' => 'integer',
        'cantidad_fallos' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Constantes para los ENUMs
    const TIPO_CONEXION = [
        'USB', 'WIFI', 'ETHERNET', 'WIFI-DIRECT', 'SERIAL', 'WI-FI', 'BLUETOOTH'
    ];

    const ESTADO_IMPRESORA = [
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
            ->where('mantenible_type', 'impresora')
            ->orderBy('fecha_mantenimiento', 'desc');
    }

    public function getMarcaImpresoraAttribute(): string
    {
        return $this->marca?->nombre_marca ?? 'N/A';
    }

    public function getModeloImpresoraAttribute(): string
    {
        return $this->modelo?->nombre_modelo ?? 'N/A';
    }

    // Scopes para búsquedas comunes
    public function scopeActivos($query)
    {
        return $query->whereIn('estado_impresora', ['Operativo', 'Operativo con Observacion', 'En mantenimiento']);
    }

    public function scopeOperativos($query)
    {
        return $query->where('estado_impresora', 'Operativo');
    }

    public function scopeDeBaja($query)
    {
        return $query->where('estado_impresora', 'Baja');
    }

    public function scopePorOficina($query, $oficinaId)
    {
        return $query->where('oficina_id', $oficinaId);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado_impresora', $estado);
    }

    public function scopePorTipoConexion($query, $tipoConexion)
    {
        return $query->where('tipo_conexion', $tipoConexion);
    }

    // Métodos útiles
    public function isActiva(): bool
    {
        return in_array($this->estado_impresora, ['Operativo', 'Operativo con Observacion', 'En mantenimiento']);
    }

    public function isOptima(): bool
    {
        return $this->estado_impresora === 'Operativo';
    }

    public function isDeBaja(): bool
    {
        return $this->estado_impresora === 'Baja';
    }

    public function getPorcentajeVidaUtil(): ?float
    {
        if (!$this->capacidad_impresion || $this->capacidad_impresion <= 0) {
            return null;
        }

        return round(($this->cantidad_impresion / $this->capacidad_impresion) * 100, 2);
    }

    public function ultimoMantenimiento()
    {
        return $this->hasOne(Mantenimiento::class, 'mantenible_id')
            ->where('mantenible_type', 'impresora')
            ->latestOfMany('fecha_mantenimiento');
    }

    // Accessor para mostrar estado en español
    public function getEstadoTextoAttribute(): string
    {
        return $this->estado_impresora ?? 'N/A';
    }

    // Accessor para tipo de conexión
    public function getTipoConexionTextoAttribute(): string
    {
        $tipos = [
            'USB' => 'USB',
            'WIFI' => 'WiFi',
            'WI-FI' => 'WiFi',
            'ETHERNET' => 'Ethernet',
            'WIFI-DIRECT' => 'WiFi Direct',
            'SERIAL' => 'Serial',
            'BLUETOOTH' => 'Bluetooth',
        ];

        return $tipos[$this->tipo_conexion] ?? ($this->tipo_conexion ?? 'N/A');
    }
}