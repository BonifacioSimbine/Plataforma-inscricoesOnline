<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exames extends Model
{
    use HasFactory;

    protected $table = 'exames';

    protected $fillable = [
        'designacao',
        'data_realizacao',
        'curso_id',
    ];

    protected $casts = [
        'data_realizacao' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
