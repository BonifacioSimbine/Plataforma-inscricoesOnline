<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Candidatos;
use App\Models\Exames;

class Resultado extends Model
{
    use HasFactory;

    protected $table = 'resultados';

    protected $fillable = [
        'candidato_id',
        'exame_id',
        'nota_final',
        'classificacao',
        'observacoes',
        'arquivo_path',
        'publicado_em'
    ];

    protected $casts = [
        'nota_final' => 'decimal:2',
        'publicado_em' => 'datetime',
        'data_realizacao' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
   
    public function candidato()
    {
		return $this->belongsTo(Candidatos::class, 'candidato_id');
    }

    
    public function exame()
    {
		return $this->belongsTo(Exames::class, 'exame_id');
    }

    
    public static function getByUser(int $userId)
    {
        return static::with(['exame', 'candidato'])
            ->whereHas('candidato', function($query) use ($userId) {
                $query->where('usuario_id', $userId);
            })
            ->orderBy('publicado_em', 'desc')
            ->get();
    }

    
    public static function getByIdAndUser(int $resultadoId, int $userId)
    {
        return static::with(['exame', 'candidato'])
            ->where('id', $resultadoId)
            ->whereHas('candidato', function($query) use ($userId) {
                $query->where('usuario_id', $userId);
            })
            ->first();
    }

    
    public static function getEstatisticasCandidatura(int $userId): array
    {
        
        
        $totalCandidatos = Candidatos::count();
        $vagasDisponiveis = 50; 
        $resultadoUsuario = static::getByUser($userId)->first();

        return [
            'total_candidatos' => $totalCandidatos,
            'vagas_disponiveis' => $vagasDisponiveis,
            'media_geral' => $resultadoUsuario ? $resultadoUsuario->nota_final : 0,
            'posicao_relativa' => 45, 
            'percentil' => 75 
        ];
    }

   
    public static function verificarResultadosPublicados(int $userId): bool
    {
        return static::whereHas('candidato', function($query) use ($userId) {
            $query->where('usuario_id', $userId);
        })->exists();
    }

     
        public function getArquivoUrlAttribute(): ?string
    {
        if (!$this->arquivo_path) {
            return null;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->arquivo_path);
    }

   
    public function getNotaFormatadaAttribute(): string
    {
        return number_format($this->nota_final, 1, ',', ' ');
    }

  
    public function isAprovado(): bool
    {
        return $this->nota_final >= 10.0; 
    }

   
    public function getClassificacaoDescritivaAttribute(): string
    {
        $classificacoes = [
            'Excelente' => [18, 20],
            'Muito Bom' => [16, 17.9],
            'Bom' => [14, 15.9],
            'Suficiente' => [10, 13.9],
            'Insuficiente' => [0, 9.9]
        ];

        foreach ($classificacoes as $descricao => $intervalo) {
            if ($this->nota_final >= $intervalo[0] && $this->nota_final <= $intervalo[1]) {
                return $descricao;
            }
        }

        return 'Não Classificado';
    }

    
    public function scopeAprovados($query)
    {
        return $query->where('nota_final', '>=', 10.0);
    }

    
    public function scopeReprovados($query)
    {
        return $query->where('nota_final', '<', 10.0);
    }

  
    public function scopePublicados($query)
    {
        return $query->whereNotNull('publicado_em');
    }

  
    public function isPublicado(): bool
    {
        return $this->publicado_em !== null;
    }

  
    public function getPublicadoEmFormatadoAttribute(): string
    {
        return $this->publicado_em ? $this->publicado_em->format('d/m/Y H:i') : 'Não publicado';
    }

   
    public function getDataRealizacaoFormatadaAttribute(): string
    {
        return $this->exame && $this->exame->data_realizacao 
            ? $this->exame->data_realizacao->format('d/m/Y')
            : 'N/A';
    }
}