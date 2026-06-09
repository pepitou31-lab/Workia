<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'nombre',
        'descripcion',
        'email',
        'telefono',
        'ubicacion',
        'logo',
    ];

    protected $table = 'empresas';

    /**
     * Relación: Empresa pertenece a un usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Relación: Empresa tiene muchas ofertas
     */
    public function ofertas(): HasMany
    {
        return $this->hasMany(Oferta::class, 'empresa_id');
    }
}
