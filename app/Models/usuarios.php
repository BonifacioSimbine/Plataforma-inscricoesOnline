<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class usuarios extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';
    
    protected $fillable = [
        'nome_completo',
        'username',
        'email',
        'password',
        'user_role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'password_confirmation'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $timestamps = true;

    /**
     * Relação com candidatura (se aplicável)
     */
    public function candidatura()
    {
        return $this->hasOne(Candidatos::class, 'usuario_id');
    }

    /**
     * Relação com pagamentos (se aplicável)
     */
    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'user_id');
    }

    /**
     * Relação com documentos (se aplicável)
     */
    public function documentos()
    {
        return $this->hasMany(Documento::class, 'user_id');
    }

    /**
     * Verificar se é administrador
     */
    public function isAdmin(): bool
    {
        return $this->user_role === 'admin' || $this->user_role === 'administrador';
    }

    /**
     * Verificar se é candidato
     */
    public function isCandidato(): bool
    {
        return $this->user_role === 'candidato' || $this->user_role === 'candidate';
    }

    /**
     * Verificar se é usuário normal
     */
    public function isUser(): bool
    {
        return $this->user_role === 'user' || $this->user_role === 'usuario';
    }

    /**
     * Get the role_id attribute (para compatibilidade com o sistema existente)
     */
    public function getRoleIdAttribute()
    {
        return $this->mapUserRoleToId();
    }

    /**
     * Mapear user_role para role_id numérico
     */
    private function mapUserRoleToId(): int
    {
        switch ($this->user_role) {
            case 'admin':
            case 'administrador':
                return 1;
            case 'candidato':
            case 'candidate':
                return 2;
            case 'user':
            case 'usuario':
            default:
                return 3;
        }
    }

    /**
     * Get the nome attribute (para compatibilidade)
     */
    public function getNomeAttribute()
    {
        return $this->nome_completo;
    }

    /**
     * Set the nome attribute (para compatibilidade)
     */
    public function setNomeAttribute($value)
    {
        $this->attributes['nome_completo'] = $value;
    }

    /**
     * Buscar usuário por username
     */
    public static function findByUsername($username)
    {
        return static::where('username', $username)->first();
    }

    /**
     * Buscar usuário por email
     */
    public static function findByEmail($email)
    {
        return static::where('email', $email)->first();
    }

    /**
     * Scope para usuários ativos
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope por tipo de usuário
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('user_role', $tipo);
    }

    /**
     * Verificar se o usuário tem uma candidatura ativa
     */
    public function temCandidaturaAtiva(): bool
    {
        return $this->candidatura !== null;
    }

    /**
     * Verificar se o usuário completou o perfil
     */
    public function perfilCompleto(): bool
    {
        return !empty($this->nome_completo) && 
               !empty($this->email) && 
               !empty($this->username);
    }

    /**
     * The boot method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Evento para criar username se não existir
        static::creating(function ($user) {
            if (empty($user->username) && !empty($user->email)) {
                $user->username = strtok($user->email, '@');
            }
        });

        // Evento para garantir que password_confirmation não seja salvo
        static::saving(function ($user) {
            if (isset($user->attributes['password_confirmation'])) {
                unset($user->attributes['password_confirmation']);
            }
        });
    }
}