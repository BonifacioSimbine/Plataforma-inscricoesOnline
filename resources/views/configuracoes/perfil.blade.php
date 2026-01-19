<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Sistema de Candidatura</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --success: #28a745;
        }

        .container { max-width: 800px; margin: 0 auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .back-button { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--primary); color: white; text-decoration: none; border-radius: 8px; }
        .page-title { font-size: 2rem; font-weight: 700; }
        
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 2rem; }
        
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-input { width: 100%; padding: 0.875rem 1rem; border: 2px solid #e9ecef; border-radius: 8px; font-size: 1rem; }
        
        .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 1rem 2rem; background: var(--primary); color: white; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="/candidato/dashboard" class="back-button">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <h1 class="page-title">Configurações</h1>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Perfil do Utilizador</h2>
            
            <form action="/candidato/configuracoes/actualizar" method="POST">
                @csrf
                <input type="hidden" name="acao" value="perfil">
                
                <div class="form-group">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" name="nome" class="form-input" value="{{ old('nome', $userData['nome'] ?? '') }}" required>
                    @error('nome')
                        <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $userData['email'] ?? '') }}" required>
                    @error('email')
                        <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Actualizar Perfil
                </button>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Alterar Senha</h2>
            
            <form action="/candidato/configuracoes/actualizar" method="POST">
                @csrf
                <input type="hidden" name="acao" value="senha">
                
                <div class="form-group">
                    <label class="form-label">Senha Actual</label>
                    <input type="password" name="senha_atual" class="form-input" required>
                    @error('senha_atual')
                        <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nova Senha</label>
                    <input type="password" name="nova_senha" class="form-input" required>
                    @error('nova_senha')
                        <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Confirmar Nova Senha</label>
                    <input type="password" name="confirmar_senha" class="form-input" required>
                    @error('confirmar_senha')
                        <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-key"></i> Alterar Senha
                </button>
            </form>
        </div>
    </div>
</body>
</html>