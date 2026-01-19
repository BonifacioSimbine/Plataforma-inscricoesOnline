<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Usuário</title>
    @vite(['resources/css/style.css'])
</head>
<body class="login-body">
    <div class="login-container">
        <h1 style="font-size:1.8rem;color:#343a40;font-weight:bold;margin-bottom:25px;">
            Bem-vindo, {{ $usuarioNome ?? 'Usuário' }}
        </h1>

        <p>Este é o seu painel de usuário padrão.</p>

        <div style="margin-top: 24px;">
            <a href="/" class="btn btn-primary">Voltar para a página inicial</a>
        </div>
    </div>
</body>
</html>
