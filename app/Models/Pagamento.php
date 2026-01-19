<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\usuarios;

class Pagamento extends Model
{
    use HasFactory;

    protected $table = 'pagamentos';

    protected $fillable = [
        'user_id',
        'referencia',
        'valor',
        'metodo',
        'status',
        'comprovativo_path',
        'observacoes'
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'processado_at' => 'datetime'
    ];

   
    public function user()
    {
        return $this->belongsTo(usuarios::class, 'user_id');
    }

    
    public static function getByUser(int $userId)
    {
        return static::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

   
    public static function getByIdAndUser(int $pagamentoId, int $userId)
    {
        return static::where('id', $pagamentoId)
            ->where('user_id', $userId)
            ->first();
    }

   
    public static function getTaxaCandidatura(): float
    {
        return 500.00; 
    }

   
    public static function gerarReferencia(int $userId): string
    {
        $timestamp = time();
        $random = mt_rand(1000, 9999);
        return "PAY_{$userId}_{$timestamp}_{$random}";
    }

   
    public static function processarComprovativo(int $userId, $file): string
    {
        if (!$file || !$file->isValid()) {
            throw new \Exception('Erro no upload do comprovativo.');
        }

       
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            throw new \Exception('Tipo de arquivo não permitido. Use PDF, JPEG ou PNG.');
        }

       
        $maxSize = 2 * 1024 * 1024;
        if ($file->getSize() > $maxSize) {
            throw new \Exception('Arquivo muito grande. Tamanho máximo: 2MB.');
        }

        
        if ($file->getSize() < 1024) {
            throw new \Exception('Arquivo muito pequeno. Tamanho mínimo: 1KB.');
        }

      
        $safeName = preg_replace('/[^a-zA-Z0-9\._-]/', '_', $file->getClientOriginalName());
        $filename = 'comprovativo_' . $userId . '_' . uniqid() . '_' . $safeName;

        
        $path = $file->storeAs('comprovativos', $filename, 'public');

        if (!$path) {
            throw new \Exception('Erro ao salvar comprovativo no servidor.');
        }

        return $path;
    }

   
    public static function registrarPagamento(array $dados): bool
    {
        try {
            $pagamento = static::create([
                'user_id' => $dados['user_id'],
                'referencia' => $dados['referencia'],
                'valor' => $dados['valor'],
                'metodo' => $dados['metodo'],
                'comprovativo_path' => $dados['comprovativo_path'] ?? null,
                'status' => 'pendente'
            ]);

            return $pagamento !== null;

        } catch (\Exception $e) {
           
            if (!empty($dados['comprovativo_path']) && Storage::disk('public')->exists($dados['comprovativo_path'])) {
                Storage::disk('public')->delete($dados['comprovativo_path']);
            }
            throw $e;
        }
    }

   
    public static function verificarPagamentoAprovado(int $userId): bool
    {
        return static::where('user_id', $userId)
            ->where('status', 'aprovado')
            ->exists();
    }

  
    public function atualizarStatus(string $status, ?string $observacoes = null): bool
    {
        try {
            $this->update([
                'status' => $status,
                'observacoes' => $observacoes,
                'processado_at' => now()
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Erro ao atualizar status do pagamento {$this->id}: " . $e->getMessage());
            return false;
        }
    }

   
    public static function getEstatisticasByUser(int $userId): array
    {
        $estatisticas = static::where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total, SUM(valor) as valor_total')
            ->groupBy('status')
            ->get();

        $resultado = [
            'total' => 0,
            'valor_total' => 0,
            'aprovados' => 0,
            'pendentes' => 0,
            'rejeitados' => 0
        ];

        foreach ($estatisticas as $estatistica) {
            $resultado['total'] += $estatistica->total;
            $resultado['valor_total'] += $estatistica->valor_total;
            
            if ($estatistica->status === 'aprovado') {
                $resultado['aprovados'] = $estatistica->total;
            } elseif ($estatistica->status === 'pendente') {
                $resultado['pendentes'] = $estatistica->total;
            } elseif ($estatistica->status === 'rejeitado') {
                $resultado['rejeitados'] = $estatistica->total;
            }
        }

        return $resultado;
    }

  
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

   
    public function scopeAprovados($query)
    {
        return $query->where('status', 'aprovado');
    }

    
    public function scopeRejeitados($query)
    {
        return $query->where('status', 'rejeitado');
    }

    
    public function isAprovado(): bool
    {
        return $this->status === 'aprovado';
    }

   
    public function isPendente(): bool
    {
        return $this->status === 'pendente';
    }

    
    public function isRejeitado(): bool
    {
        return $this->status === 'rejeitado';
    }

   
    public function getValorFormatadoAttribute(): string
    {
        return number_format($this->valor, 2, ',', ' ') . ' MT';
    }

   
    public function getComprovativoUrlAttribute(): ?string
    {
        if (!$this->comprovativo_path) {
            return null;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->comprovativo_path);
    }
}