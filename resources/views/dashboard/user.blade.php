<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | {{ $usuarioNome }}</title>

    @vite(['resources/css/app.css', 'resources/css/dashboard.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

   
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </button>

 
    <div class="dashboard-layout">
        <aside class="sidebar" id="sidebar">

            <header class="sidebar-header">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2>Painel do Candidato</h2>
                <p class="user-welcome">Olá, <strong>{{ $usuarioNome }}</strong></p>
            </header>

            <nav class="sidebar-nav">
                <a href="{{ $links['dashboard'] }}" class="nav-item active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="{{ $links['actualizar_dados'] }}" class="nav-item"><i class="fas fa-edit"></i> Actualizar Dados</a>
                <a href="{{ $links['pagamentos'] }}" class="nav-item"><i class="fas fa-credit-card"></i> Pagamentos</a>
                <a href="{{ $links['consultar_estado'] }}" class="nav-item"><i class="fas fa-chart-bar"></i> Consultar Estado</a>
                <a href="{{ $links['resultados'] }}" class="nav-item"><i class="fas fa-clipboard-list"></i> Resultados</a>
                <a href="{{ $links['documentos'] }}" class="nav-item"><i class="fas fa-file-alt"></i> Documentos</a>
                <a href="{{ $links['configuracoes'] }}" class="nav-item"><i class="fas fa-cog"></i> Configurações</a>
                <a href="{{ $links['logout'] }}" class="nav-item logout"><i class="fas fa-sign-out-alt"></i> Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Dashboard do Candidato</h1>
                <div class="header-actions">
                    <div class="status-badge status-concluido">
                        <i class="fas fa-check-circle"></i> Inscrição Concluída
                    </div>
                </div>
            </header>

         
            <section class="cards-grid">
                <div class="card accent-green">
                    <div class="card-icon"><i class="fas fa-file-alt"></i></div>
                    <h3>Estado da Inscrição</h3>
                    <p class="value">Concluída</p>
                    <span class="desc">Desde {{ date('d/m/Y', strtotime($dadosInscricao['created_at'] ?? now())) }}</span>
                </div>

                <div class="card accent-blue">
                    <div class="card-icon"><i class="fas fa-credit-card"></i></div>
                    <h3>Pagamentos</h3>
                    <p class="value">{{ $statusPagamento }}</p>
                    <span class="desc">{{ $statusPagamento === 'Pago' ? 'Taxa paga' : 'Aguardando' }}</span>
                </div>

                <div class="card accent-purple">
                    <div class="card-icon"><i class="fas fa-file-upload"></i></div>
                    <h3>Documentos</h3>
                    <p class="value">{{ $documentosStatus['aprovados'] ?? 0 }}/{{ $documentosStatus['total'] ?? 0 }}</p>
                    <span class="desc">Aprovados</span>
                </div>

                <div class="card accent-yellow">
                    <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Progresso</h3>
                    <p class="value">{{ $progresso }}%</p>
                    <span class="desc">Processo de candidatura</span>
                </div>
            </section>

            <!-- NEXT STEPS -->
            <section class="next-steps">
                <h2><i class="fas fa-road"></i> Próximos Passos</h2>

                <div class="steps-list">
                    <div class="step {{ $pagamentoFeito ? 'completed' : 'current' }}">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <h4>Pagamento da Taxa</h4>
                            @if(!$pagamentoFeito)
                                <a href="{{ $links['pagamentos'] }}">Pagar Agora</a>
                            @else
                                <span class="done"><i class="fas fa-check"></i> Concluído</span>
                            @endif
                        </div>
                    </div>

                    <div class="step {{ $pagamentoFeito ? 'current' : 'disabled' }}">
                        <i class="fas fa-file-upload"></i>
                        <div>
                            <h4>Envio de Documentos</h4>
                            <a href="{{ $links['documentos'] }}">Enviar Documentos</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- EVENTS -->
            <section class="events">
                <h2><i class="fas fa-calendar"></i> Próximos Eventos</h2>

                @if(empty($eventos))
                    <p class="no-events">Nenhum evento disponível no momento</p>
                @else
                    @foreach($eventos as $evento)
                        <div class="event-item {{ $evento['importante'] ? 'important' : '' }}">
                            <div class="date">{{ date('d/m', strtotime($evento['data_evento'])) }}</div>
                            <div>
                                <h4>{{ $evento['titulo'] }}</h4>
                                <p>{{ $evento['descricao'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </section>

            <!-- QUICK ACTIONS -->
            <section class="quick-actions">
                <a href="{{ $links['actualizar_dados'] }}" class="btn"><i class="fas fa-user-edit"></i> Actualizar Dados</a>
                <a href="{{ $links['pagamentos'] }}" class="btn accent"><i class="fas fa-credit-card"></i> Pagamentos</a>
                <a href="{{ $links['documentos'] }}" class="btn"><i class="fas fa-file-upload"></i> Documentos</a>
            </section>

        </main>
    </div>

    <script>
        document.getElementById('mobileMenuToggle').onclick = () => {
            document.getElementById('sidebar').classList.toggle('active');
        };
    </script>

</body>
</html>
