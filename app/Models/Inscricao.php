<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Inscricao extends Model
{
    use HasFactory;

    protected $table = 'candidatos';

    protected $fillable = [
        'usuario_id',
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
        'deleg'
    ];

    protected $casts = [
        'dataNasc' => 'date',
    ];

   
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

   
    public static function getFormData(): array
    {
        $data = [];

    
        $data['tipos_documento'] = [
            'Bilhete de Identidade',
            'Passaporte', 
            'Carta de Condução',
            'Outro'
        ];

        $data['estados_civis'] = ['Solteiro', 'Casado', 'Divorciado', 'Viúvo'];
        $data['nacionalidades'] = ['Moçambicana', 'Estrangeira'];

     
        $queries = [
            'provincia'          => "SELECT id, designacao FROM provincia ORDER BY designacao ASC",
            'regime'             => "SELECT id, designacao FROM regime ORDER BY designacao ASC",
            'faculdade'          => "SELECT id, designacao FROM faculdades ORDER BY designacao ASC",
            'local_candidatura'  => "SELECT id, designacao FROM local_candidatura ORDER BY designacao ASC",
            'escola_pre'         => "SELECT id, designacao FROM escola_pre ORDER BY designacao ASC",
            'curso'              => "SELECT id, designacao FROM cursos ORDER BY designacao ASC",
            'delegacao'          => "SELECT id, designacao FROM delegacao ORDER BY designacao ASC"
        ];

        foreach ($queries as $key => $sql) {
            try {
                $result = DB::select($sql);
                $data[$key] = $result;
            } catch (\Throwable $e) {
                Log::error("Erro ao carregar '{$key}': " . $e->getMessage());
                $data[$key] = [];
            }
        }

        return $data;
    }

   
    public static function usuarioTemInscricao(int $usuarioId): bool
    {
        return static::where('usuario_id', $usuarioId)->exists();
    }

 
    public static function findByUserId(int $userId): ?self
    {
        $possibleColumns = ['user_id', 'usuario_id', 'id_user', 'userid', 'id_usuario'];
        
        foreach ($possibleColumns as $column) {
            try {
                $result = static::where($column, $userId)->first();
                if ($result) {
                    return $result;
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
     
        $sample = static::first();
        if ($sample) {
            Log::info("Estrutura da tabela candidatos: " . print_r($sample->getAttributes(), true));
        }
        
        return null;
    }

    public function saveInscricao(array $data): bool
    {
        try {
          
            if ($this->exists) {
                return $this->update($data);
            }
            
          
            return $this->fill($data)->save();
            
        } catch (\Exception $e) {
            Log::error("Erro ao salvar inscrição: " . $e->getMessage());
            return false;
        }
    }

   
    public function updateInscricao(array $data): bool
    {
        try {
            return $this->update($data);
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar inscrição do usuário {$this->usuario_id}: " . $e->getMessage());
            throw $e;
        }
    }

  
    public static function verificarTabelas(): array
    {
        $tabelas = [
            'provincia', 'regime', 'faculdades', 'local_candidatura', 
            'escola_pre', 'cursos', 'delegacao'
        ];
        
        $resultados = [];
        
        foreach ($tabelas as $tabela) {
            try {
                if (!DB::getSchemaBuilder()->hasTable($tabela)) {
                    $resultados[$tabela] = "ERRO: Tabela não existe";
                    Log::error(" Tabela '{$tabela}' não existe na base de dados");
                    continue;
                }

                $total = DB::table($tabela)->count();
                $resultados[$tabela] = $total;
                Log::info(" Tabela '{$tabela}': {$total} registros");
                
            } catch (\Throwable $e) {
                Log::error(" Erro ao verificar tabela '{$tabela}': " . $e->getMessage());
                $resultados[$tabela] = "ERRO: " . $e->getMessage();
            }
        }
        
        return $resultados;
    }

   
    public function scopePorUsuario($query, int $userId)
    {
        $possibleColumns = ['user_id', 'usuario_id', 'id_user', 'userid', 'id_usuario'];
        
        foreach ($possibleColumns as $column) {
            if (DB::getSchemaBuilder()->hasColumn('candidatos', $column)) {
                return $query->where($column, $userId);
            }
        }
        
        return $query;
    }

  
    public function isCompleta(): bool
    {
        $requiredFields = [
            'nome', 'apelido', 'tipoDocument', 'documentID', 'dataNasc',
            'sexo', 'estdCivil', 'nacionalidade', 'provNasc', 'provResi',
            'provCandi', 'escolaPu', 'secao', 'regime', 'opcao1', 'deleg'
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        return true;
    }
}