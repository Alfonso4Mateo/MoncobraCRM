<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlbaranBolsaImputacion extends Model
{
    use HasFactory, Auditable;

    protected $table = 'albaran_bolsa_imputaciones';

    protected $fillable = [
        'albaran_id',
        'bolsa_id',
        'importe_imputado',
        'orden',
    ];

    protected $casts = [
        'importe_imputado' => 'decimal:2',
        'orden' => 'integer',
    ];

    public function albaran(): BelongsTo
    {
        return $this->belongsTo(AlbaranCliente::class, 'albaran_id');
    }

    public function bolsa(): BelongsTo
    {
        return $this->belongsTo(Bolsa::class, 'bolsa_id');
    }
}
