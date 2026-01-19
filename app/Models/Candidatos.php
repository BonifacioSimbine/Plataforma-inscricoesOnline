<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidatos extends Model
{
    use HasFactory;

    protected $table = 'candidatos';

    protected $fillable = [
        'nome',
        'apelido',
        'tipoDocument',
        'documentID',
        'dataNasc',
        'sexo',
        'estdCivil',
        'nacionalidade',
        'provNasc',
        'provResi',
        'provCandi',
        'escolaPu',
        'secao',
        'regime',
        'opcao1',
        'opcao2',
        'deleg',
        'data_candidatura',
        'status',
        'usuario_id',
    ];

    protected $casts = [
        'dataNasc' => 'date',
        'data_candidatura' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(usuarios::class, 'usuario_id');
    }
}
