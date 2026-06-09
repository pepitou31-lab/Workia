<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Oferta extends Model
{
    use HasFactory;

    protected $fillable = [
        'empresa_id',
        'titulo',
        'descripcion',
        'salario',
        'categoria',
        'ubicacion',
        'fecha_vencimiento',
        'estado',
    ];

    protected $table = 'ofertas';

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'salario' => 'decimal:2',
    ];

    /**
     * Relación: Oferta pertenece a una empresa
     */
    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    /**
     * Relación: Oferta tiene muchas postulaciones
     */
    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class, 'oferta_id');
    }
}
