<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Administrador | {{ $usuarioNome }}</title>

  
    @vite(['resources/css/app.css', 'resources/css/style.css', 'resources/css/admin.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
 
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Abrir menu">
        <i class="fas fa-bars"></i>
    </button>

  
    <div class="overlay" id="overlay"></div>

    <div class="admin-container">
     
        <aside class="sidebar" id="sidebar">
            <div>
                <div class="sidebar-header">
                    <div class="logo">
                        <i class="fas fa-screwdriver-wrench"></i>
                        <span>Admin UP</span>
                    </div>
                </div>

                <ul class="nav-menu">
                    <li>
                        <a href="/admin/dashboard" class="active">
                            <i class="fas fa-home"></i>
                            <span>Início</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/candidatos">
                            <i class="fas fa-user-graduate"></i>
                            <span>Candidatos</span>
                            <span class="nav-badge" id="candidatosBadge">{{ $estatisticas['candidatos'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/auxiliares">
                            <i class="fas fa-table"></i>
                            <span>Tabelas</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/usuarios">
                            <i class="fas fa-user-shield"></i>
                            <span>Usuários</span>
                            <span class="nav-badge" id="usuariosBadge">{{ $estatisticas['usuarios'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/resultados">
                            <i class="fas fa-bullhorn"></i>
                            <span>Resultados</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/config">
                            <i class="fas fa-gear"></i>
                            <span>Configurações</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-footer">
                <i class="fas fa-university"></i> UP Maputo © 2025
            </div>
        </aside>

        <div class="main-content">
            <header class="dashboard-header">
                <h2>
                    <i class="fas fa-user-shield"></i>
                    Painel do Administrador
                </h2>
                
                <div class="header-actions">
                    <div class="user-profile">
                        <div class="user-avatar">
                            {{ strtoupper(substr($usuarioNome, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ $usuarioNome }}</span>
                            <span class="user-role">Administrador</span>
                        </div>
                    </div>
                    
                    <a href="/logout" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </a>
                </div>
            </header>

            <div class="dashboard-content">
                <!-- Estatísticas -->
                <div class="stats-grid">
                    <div class="stat-card card-primary animate-in">
                        <div class="stat-card-header">
                            <h3>Candidatos</h3>
                            <div class="stat-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                        <p class="stat-value" id="statCandidatos">
                            {{ number_format($estatisticas['candidatos'] ?? 0, 0, ',', '.') }}
                        </p>
                        <div class="stat-change {{ $mudancas['candidatos']['direcao'] ?? 'positive' }}" id="candidatosChange">
                            <i class="fas fa-arrow-{{ ($mudancas['candidatos']['direcao'] ?? 'positive') === 'positive' ? 'up' : 'down' }}"></i>
                            <span>{{ $mudancas['candidatos']['percentual'] ?? '0' }}% desde ontem</span>
                        </div>
                    </div>
                    
                    <div class="stat-card card-warning animate-in">
                        <div class="stat-card-header">
                            <h3>Inscrições</h3>
                            <div class="stat-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                        </div>
                        <p class="stat-value" id="statInscricoes">
                            {{ number_format($estatisticas['inscricoes'] ?? 0, 0, ',', '.') }}
                        </p>
                        <div class="stat-change {{ $mudancas['inscricoes']['direcao'] ?? 'positive' }}" id="inscricoesChange">
                            <i class="fas fa-arrow-{{ ($mudancas['inscricoes']['direcao'] ?? 'positive') === 'positive' ? 'up' : 'down' }}"></i>
                            <span>{{ $mudancas['inscricoes']['percentual'] ?? '0' }}% desde ontem</span>
                        </div>
                    </div>
                    
                    <div class="stat-card card-secondary animate-in">
                        <div class="stat-card-header">
                            <h3>Usuários</h3>
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <p class="stat-value" id="statUsuarios">
                            {{ number_format($estatisticas['usuarios'] ?? 0, 0, ',', '.') }}
                        </p>
                        <div class="stat-change {{ $mudancas['usuarios']['direcao'] ?? 'positive' }}" id="usuariosChange">
                            <i class="fas fa-arrow-{{ ($mudancas['usuarios']['direcao'] ?? 'positive') === 'positive' ? 'up' : 'down' }}"></i>
                            <span>{{ $mudancas['usuarios']['percentual'] ?? '0' }}% desde ontem</span>
                        </div>
                    </div>
                    
                    <div class="stat-card card-info animate-in">
                        <div class="stat-card-header">
                            <h3>Pagamentos</h3>
                            <div class="stat-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                        </div>
                        <p class="stat-value" id="statPagamentos">
                            {{ number_format($estatisticas['pagamentos'] ?? 0, 0, ',', '.') }}
                        </p>
                        <div class="stat-change {{ $mudancas['pagamentos']['direcao'] ?? 'positive' }}" id="pagamentosChange">
                            <i class="fas fa-arrow-{{ ($mudancas['pagamentos']['direcao'] ?? 'positive') === 'positive' ? 'up' : 'down' }}"></i>
                            <span>{{ $mudancas['pagamentos']['percentual'] ?? '0' }}% desde ontem</span>
                        </div>
                    </div>
                </div>

                <div class="chart-container animate-in">
                    <div class="section-header">
                        <h3><i class="fas fa-chart-line"></i> Estatísticas em Tempo Real</h3>
                        <div class="section-actions">
                            <button class="btn btn-outline" id="refreshCharts">
                                <i class="fas fa-sync-alt"></i> Atualizar
                            </button>
                        </div>
                    </div>
                    <div class="chart-placeholder">
                        <i class="fas fa-chart-bar" style="font-size: 3rem; margin-right: 1rem;"></i>
                        <span>Gráficos de desempenho do sistema</span>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <div class="grid-section animate-in">
                        <div class="section-header">
                            <h3><i class="fas fa-tasks"></i> Gestão de Processos</h3>
                            <div class="section-actions">
                                <button class="btn btn-outline" id="filterBtn">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                                <button class="btn btn-primary" id="newBtn">
                                    <i class="fas fa-plus"></i> Novo
                                </button>
                            </div>
                        </div>
                        
                        <p class="mb-3">Selecione uma das opções abaixo para gerir informações do sistema.</p>
                        
                        <div class="quick-actions-grid">
                            <a href="/admin/candidatos" class="action-card">
                                <i class="fas fa-user-graduate"></i>
                                <span>Candidatos</span>
                            </a>
                            <a href="/admin/cursos" class="action-card">
                                <i class="fas fa-book"></i>
                                <span>Cursos</span>
                            </a>
                            <a href="/admin/delegacoes" class="action-card">
                                <i class="fas fa-building"></i>
                                <span>Delegações</span>
                            </a>
                            <a href="/admin/relatorios" class="action-card">
                                <i class="fas fa-chart-line"></i>
                                <span>Relatórios</span>
                            </a>
                            <a href="/admin/config" class="action-card">
                                <i class="fas fa-gear"></i>
                                <span>Configurações</span>
                            </a>
                            <a href="/admin/backup" class="action-card">
                                <i class="fas fa-database"></i>
                                <span>Backup</span>
                            </a>
                        </div>
                    </div>

                    <div class="grid-section animate-in">
                        <div class="section-header">
                            <h3><i class="fas fa-hourglass-half"></i> Pendências</h3>
                            <button class="btn btn-outline" id="moreActions">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                        
                        <ul class="pending-list" id="pendingList">
                            @if (!empty($pendentes))
                                @foreach ($pendentes as $index => $p)
                                    <li class="pending-item" data-id="{{ $p['id'] ?? $index }}">
                                        <div class="item-info">
                                            <span class="item-name">{{ $p['nome'] }}</span>
                                            <span class="item-details">{{ $p['curso'] ?? 'Curso não definido' }}</span>
                                        </div>
                                        <div class="item-actions">
                                            <button class="btn-action btn-approve" title="Aprovar" data-id="{{ $p['id'] ?? $index }}">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn-action btn-reject" title="Rejeitar" data-id="{{ $p['id'] ?? $index }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </li>
                                @endforeach
                            @else
                                <li class="pending-item text-center">
                                    <div class="item-info">
                                        <span class="item-name">Nenhuma pendência</span>
                                        <span class="item-details">Todas as solicitações foram processadas</span>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
       
        document.addEventListener('DOMContentLoaded', function() {
           
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
