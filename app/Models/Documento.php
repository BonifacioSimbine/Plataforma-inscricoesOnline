<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\usuarios;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documentos';

    protected $fillable = [
        'user_id',
        'tipo',
        'nome_arquivo',
        'caminho_arquivo',
        'tamanho',
        'mime_type',
        'status',
        'observacoes'
    ];

    protected $casts = [
        'tamanho' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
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

    
    
    public static function getByIdAndUser(int $documentoId, int $userId)
    {
        return static::where('id', $documentoId)
            ->where('user_id', $userId)
            ->first();
    }

   
    
    public static function uploadDocumento(int $userId, string $tipo, $file): self
    {
        if (!$file || !$file->isValid()) {
            throw new \Exception('Erro no upload do arquivo.');
        }

      
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            throw new \Exception('Tipo de arquivo não permitido. Use PDF, JPEG ou PNG.');
        }

       
        $maxSize = 5 * 1024 * 1024;
        if ($file->getSize() > $maxSize) {
            throw new \Exception('Arquivo muito grande. Tamanho máximo: 5MB.');
        }

       
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() . '_' . $userId . '.' . $extension;
        $filepath = $file->storeAs('documentos', $filename, 'public');

        if (!$filepath) {
            throw new \Exception('Erro ao salvar arquivo.');
        }

        
        return static::create([
            'user_id' => $userId,
            'tipo' => $tipo,
            'nome_arquivo' => $file->getClientOriginalName(),
            'caminho_arquivo' => $filepath,
            'tamanho' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'status' => 'pendente'
        ]);
    }

    
    public function getUrlAttribute(): ?string
    {
        if (!$this->caminho_arquivo) {
            return null;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->caminho_arquivo);
    }

   
    public function getCaminhoAbsolutoAttribute(): ?string
    {
        if (!$this->caminho_arquivo) {
            return null;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->path($this->caminho_arquivo);
    }

   
    public function getTamanhoFormatadoAttribute(): string
    {
        $bytes = $this->tamanho;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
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

  
    public function atualizarStatus(string $status, ?string $observacoes = null): bool
    {
        try {
            $this->update([
                'status' => $status,
                'observacoes' => $observacoes
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Erro ao atualizar status do documento {$this->id}: " . $e->getMessage());
            return false;
        }
    }

 
    public function scopeAprovados($query)
    {
        return $query->where('status', 'aprovado');
    }

   
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

   
    public function scopeRejeitados($query)
    {
        return $query->where('status', 'rejeitado');
    }

 
    public function scopePorTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

 
    public function getTipoDescricaoAttribute(): string
    {
        $tipos = [
            'bi' => 'Bilhete de Identidade',
            'certificado' => 'Certificado de Habilitações',
            'foto' => 'Fotografia',
            'outro' => 'Outro Documento'
        ];

        return $tipos[$this->tipo] ?? 'Documento';
    }

    
    public function deleteWithFile(): bool
    {
        try {
          
            if ($this->caminho_arquivo && Storage::disk('public')->exists($this->caminho_arquivo)) {
                Storage::disk('public')->delete($this->caminho_arquivo);
            }

         
            return $this->delete();

        } catch (\Exception $e) {
            Log::error("Erro ao deletar documento {$this->id}: " . $e->getMessage());
            return false;
        }
    }
}