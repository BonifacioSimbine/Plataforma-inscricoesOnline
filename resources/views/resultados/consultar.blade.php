<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - Sistema de Candidatura</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --success: #28a745;
            --warning: #ffc107;
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .back-button { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--primary); color: white; text-decoration: none; border-radius: 8px; }
        .page-title { font-size: 2rem; font-weight: 700; }
        
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 2rem; }
        
        .results-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
        .result-item { background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 4px solid var(--primary); }
        
        .empty-state { text-align: center; padding: 3rem; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="/candidato/dashboard" class="back-button">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <h1 class="page-title">Resultados</h1>
        </div>

        @if(!$temResultados)
            <div class="card empty-state">
                <i class="fas fa-clipboard-list" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h2>Resultados Indisponíveis</h2>
                <p>Os resultados ainda não foram publicados. Verifique novamente mais tarde.</p>
            </div>
        @else
            <div class="results-grid">
                @foreach($resultados as $resultado)
                    <div class="result-item">
                        <h3>{{ $resultado['exame_nome'] }}</h3>
                        <p><strong>Nota:</strong> {{ $resultado['nota_final'] ?? 'N/A' }}</p>
                        <p><strong>Classificação:</strong> {{ $resultado['classificacao'] ?? 'Pendente' }}</p>
                        <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($resultado['data_realizacao'])->format('d/m/Y') }}</p>
                        @if(!empty($resultado['arquivo_path']))
                            <a href="/candidato/resultados/download/{{ $resultado['id'] }}" class="back-button" style="margin-top: 1rem;">
                                <i class="fas fa-download"></i> Download
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>