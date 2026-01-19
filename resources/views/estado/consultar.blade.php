<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado da Candidatura - Sistema de Candidatura</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --success: #28a745;
            --warning: #ffc107;
            --secondary: #6c757d;
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .back-button { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--primary); color: white; text-decoration: none; border-radius: 8px; }
        .page-title { font-size: 2rem; font-weight: 700; }
        
        .progress-container { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 2rem; }
        .progress-bar { height: 8px; background: #e9ecef; border-radius: 4px; overflow: hidden; margin: 1rem 0; }
        .progress-fill { height: 100%; background: var(--primary); border-radius: 4px; }
        
        .steps-container { display: flex; flex-direction: column; gap: 1rem; }
        .step-item { display: flex; gap: 1rem; padding: 1.5rem; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 4px solid; }
        .step-item.concluido { border-left-color: var(--success); }
        .step-item.andamento { border-left-color: var(--warning); }
        .step-item.pendente { border-left-color: var(--secondary); }
        .step-indicator { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .step-item.concluido .step-indicator { background: var(--success); color: white; }
        .step-item.andamento .step-indicator { background: var(--warning); color: white; }
        .step-item.pendente .step-indicator { background: var(--secondary); color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="/candidato/dashboard" class="back-button">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <h1 class="page-title">Estado da Candidatura</h1>
        </div>

        <div class="progress-container">
            <h2>Progresso da Candidatura: {{ $progresso }}%</h2>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $progresso }}%"></div>
            </div>
        </div>

        <div class="steps-container">
            @foreach($proximosPassos as $passo)
                <div class="step-item {{ $passo['status'] }}">
                    <div class="step-indicator">
                        <i class="fas fa-{{ $passo['icone'] }}"></i>
                    </div>
                    <div>
                        <h3>{{ $passo['titulo'] }}</h3>
                        <p>{{ $passo['descricao'] }}</p>
                        @if(isset($passo['acao']))
                            <a href="{{ $passo['acao'] }}" style="color: var(--primary); text-decoration: none;">
                                <i class="fas fa-arrow-right"></i> Realizar ação
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>