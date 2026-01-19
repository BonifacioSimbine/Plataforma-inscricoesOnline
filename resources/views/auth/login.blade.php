@php
    $title = $title ?? 'Login na Plataforma';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/style.css'])
</head>
<body class="login-body">

    <div class="login-container">
       
        <img src="{{ asset('image/up2w.png') }}" alt="Logo Plataforma" class="logo" style="width:80px;height:80px;object-fit:cover;margin-bottom:20px;">
        <h1 style="font-size:1.8rem;color:#343a40;font-weight:bold;margin-bottom:25px;">Acessar Plataforma</h1>

       
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" autocomplete="off" class="login-form">
            @csrf
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required autofocus value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha" minlength="4" required>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin: 0; font-size: 0.875rem;">Lembrar-me</label>
            </div>
            <div class="forgot-password">
                <a href="/forgot-password">Esqueceu a senha?</a>
            </div>
            <button type="submit" class="btn btn-primary">Entrar</button>
        </form>
        <div class="register-link">
            <span>Ainda não tem conta?</span>
            <a href="/register">Cadastre-se</a>
        </div>
    </div>

</body>
</html>