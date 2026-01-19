<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | {{ $usuarioNome ?? 'Candidato' }}</title>
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/css/candidato.css">
</head>
<body>
    <div class="simple-dashboard">
        <header class="dashboard-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-user-graduate"></i>
                    Bem-vindo, {{ htmlspecialchars($usuarioNome ?? 'Candidato') }}!
                </h1>
                <p>Este é o seu painel de controle da candidatura.</p>
            </div>
        </header>

        <main class="dashboard-main">
            @if (!$inscricaoCompleta ?? false)
              
                <div class="status-alert alert-warning">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="alert-content">
                        <h3>A sua Inscrição está Pendente!</h3>
                        <p>Para que possamos registá-lo(a) para os <strong>Exames de Admissão</strong>, é necessário completar o seu formulário de candidatura detalhado.</p>
                    </div>
                </div>
                
                <div class="action-card">
                    <div class="card-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <div class="card-content">
                        <h3>Complete a Sua Inscrição</h3>
                        <p>Preencha o formulário de candidatura para garantir o seu registo nos Exames de Admissão da Universidade Pedagógica.</p>
                        
                        <div class="features-list">
                            <div class="feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Processo rápido e simples</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Guia passo-a-passo</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-check-circle"></i>
                                <span>Suporte disponível</span>
                            </div>
                        </div>
                        
                        <a href="{{ $linkInscricao ?? '/inscricao' }}" class="btn btn-primary btn-large">
                            <i class="fas fa-pencil-alt"></i>
                            Preencher Formulário Agora
                        </a>
                        
                        <p class="help-text">
                            <i class="fas fa-clock"></i>
                            Tempo estimado: 10-15 minutos
                        </p>
                    </div>
                </div>
                
            @else
             
                <div class="loading-redirect">
                    <div class="spinner">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <p>Redirecionando para o painel completo...</p>
                </div>
                
                <script>
                    setTimeout(() => {
                        window.location.href = '/candidato/dashboard';
                    }, 2000);
                </script>
            @endif

            <div class="dashboard-footer">
                <a href="{{ $linkLogout ?? '/logout' }}" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i>
                    Sair do Sistema
                </a>
            </div>
        </main>
    </div>
</body>
</html>