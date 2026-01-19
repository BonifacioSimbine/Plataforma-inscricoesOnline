<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>
    @vite(['resources/css/register.css'])
</head>
<body>
<div class="register-container">
    <img src="/image/up2w.png" alt="Logo" class="register-logo">
    <h1 class="register-title">Registrar Novo Usuário</h1>

    @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ url('/register') }}" class="register-form">
        @csrf
        <div class="form-group">
            <label for="nome_completo">Nome</label>
            <input type="text" name="nome_completo" required>
        </div>
        <div class="form-group">
            <label for="username">Usuário</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirme a Senha</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrar</button>
    </form>

    <div class="register-footer">
        &copy; {{ date('Y') }} OnlinePlatform. Todos os direitos reservados.
    </div>
</div>
</body>
</html>
