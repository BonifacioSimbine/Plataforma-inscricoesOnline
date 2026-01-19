<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualização de Dados - Universidade Pedagógica</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #8b5cf6;
            --primary-dark: #7c3aed;
            --primary-light: #ede9fe;
            --success: #10b981;
            --warning: #f59e0b;
            --error: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --border-radius: 8px;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%);
            color: var(--gray-800);
            line-height: 1.6;
            min-height: 100vh;
        }

        .app-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Moderno */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: var(--shadow);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .logo-text {
            height: 50px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .app-title {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-link {
            text-decoration: none;
            color: var(--gray-600);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--primary-light);
        }

        .nav-link.current {
            color: var(--primary);
            background: var(--primary-light);
        }

        .nav-link.current::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 1rem;
            right: 1rem;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }

        /* Container Principal */
        .actualizacao-container {
            flex: 1;
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--gray-900), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-header p {
            color: var(--gray-600);
            font-size: 1.1rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .status-badge.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .status-badge.warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gray-200);
            z-index: 1;
        }

        .progress-bar {
            position: absolute;
            top: 15px;
            left: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
            z-index: 2;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 3;
        }

        .step-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray-500);
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .step.active .step-icon {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        .step-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-500);
        }

        .step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }

        /* Form Elements */
        .form-section {
            margin-bottom: 2.5rem;
            display: none;
        }

        .form-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--primary-light);
        }

        .section-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.25rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--gray-700);
            font-size: 0.9rem;
        }

        .form-label.required::after {
            content: ' *';
            color: var(--error);
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            background: white;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
            background: white;
        }

        .form-control::placeholder {
            color: var(--gray-400);
        }

        /* Radio Group Moderno */
        .radio-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .radio-option {
            position: relative;
        }

        .radio-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .radio-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
        }

        .radio-option input[type="radio"]:checked + .radio-label {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary);
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.15);
        }

        .radio-option input[type="radio"]:focus + .radio-label {
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        /* Botões */
        .form-actions {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-200);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.5rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: var(--shadow);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .btn-secondary:hover {
            background: var(--gray-200);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-loading {
            position: relative;
            color: transparent;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Alertas */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-warning {
            background: #fffbeb;
            border: 1px solid #fed7aa;
            color: #92400e;
        }

        .alert-info {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1e40af;
        }

        .alert-icon {
            font-size: 1.1rem;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        /* Debug Info */
        .debug-info {
            background: var(--gray-50);
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
            font-size: 0.875rem;
        }

        .debug-success {
            border-left-color: var(--success);
            background: #f0fdf4;
        }

        .debug-error {
            border-left-color: var(--error);
            background: #fef2f2;
        }

        /* Informações do Candidato */
        .candidate-info {
            background: var(--primary-light);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            border: 1px solid var(--primary);
        }

        .candidate-info h3 {
            color: var(--primary-dark);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 0.875rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            color: var(--gray-800);
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .logo-container {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }

            .nav-links {
                justify-content: center;
                gap: 1rem;
            }

            .form-card {
                padding: 1.5rem;
                margin: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .progress-steps {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .radio-group {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .form-header h1 {
                font-size: 1.5rem;
            }

            .section-header {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }

            .btn {
                width: 100%;
            }
        }

        /* Animações especiais */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .shake {
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .updated-field {
            background: #f0fdf4 !important;
            border-color: #10b981 !important;
            transition: all 0.5s ease;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <header class="navbar">
            <div class="logo-container">
                <img src="{{ asset('image/up3.png') }}" alt="Universidade Pedagógica" class="logo-text"> 
                <span class="app-title">Universidade Pedagógica - Atualização de Dados</span>
            </div>
            <nav class="nav-links">
                <a href="/candidato/dashboard" class="nav-link">Dashboard</a>
                <a href="/candidato/dados" class="nav-link current">Meus Dados</a>
                <a href="/candidato/documentos" class="nav-link">Documentos</a>
                <a href="/candidato/pagamentos" class="nav-link">Pagamentos</a>
            </nav>
        </header>

        <main class="actualizacao-container">
            <div class="form-card">
                <div class="form-header">
                    <h1>Atualização de Dados da Candidatura</h1>
                    <p>Actualize os seus dados pessoais e de candidatura abaixo</p>
                    
                    @if($hasDadosCandidato)
                        <div class="status-badge success">
                            <i class="fas fa-check-circle"></i>
                            Dados actuais carregados com sucesso
                        </div>
                    @else
                        <div class="status-badge warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            A carregar dados...
                        </div>
                    @endif
                </div>

                <!-- Informações do Candidato -->
                @if($hasDadosCandidato)
                <div class="candidate-info">
                    <h3><i class="fas fa-info-circle"></i> Informações da Sua Candidatura</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Número de Candidatura</span>
                            <span class="info-value">#{{ $dadosCandidato['numero_candidatura'] ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Estado da Candidatura</span>
                            <span class="info-value">{{ $dadosCandidato['estado'] ?? 'Pendente' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Data de Inscrição</span>
                            <span class="info-value">
                                @if(isset($dadosCandidato['created_at']))
                                    {{ \Carbon\Carbon::parse($dadosCandidato['created_at'])->format('d/m/Y') }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Progress Steps -->
                <div class="progress-steps">
                    <div class="progress-bar" id="progressBar"></div>
                    <div class="step active" data-step="1">
                        <div class="step-icon">1</div>
                        <span class="step-label">Dados Pessoais</span>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-icon">2</div>
                        <span class="step-label">Localização</span>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-icon">3</div>
                        <span class="step-label">Formação</span>
                    </div>
                </div>

                <div class="debug-info {{ count($provincias) > 0 ? 'debug-success' : 'debug-error' }}">
                   
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle alert-icon"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle alert-icon"></i>
                        <div>
                            <strong>Erro:</strong> 
                            {{ is_array(session('error')) ? implode('<br>', session('error')) : session('error') }}
                        </div>
                    </div>
                @endif

                @if(!$hasDadosCandidato && count($provincias) === 0)
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle alert-icon"></i>
                        <div>
                            <strong>⚠️ Atenção:</strong> Não foi possível carregar os seus dados. 
                            Contacte o suporte técnico.
                        </div>
                    </div>
                @else
                    <form method="POST" action="{{ route('inscricao.actualizar.post') }}" id="formActualizacao">
                        @csrf

                        <!-- Seção 1: Dados Pessoais -->
                        <div class="form-section active" id="section1">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-user-edit"></i>
                                </div>
                                <h2 class="section-title">Dados Pessoais</h2>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle alert-icon"></i>
                                <div>Actualize os seus dados pessoais. Campos marcados com * são obrigatórios.</div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nome" class="required">Nome Próprio</label>
                                    <input type="text" id="nome" name="nome" class="form-control" 
                                           value="{{ old('nome', $dadosCandidato['nome'] ?? '') }}" 
                                           placeholder="Digite o seu nome próprio" required>
                                    @error('nome')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="apelido" class="required">Apelido</label>
                                    <input type="text" id="apelido" name="apelido" class="form-control" 
                                           value="{{ old('apelido', $dadosCandidato['apelido'] ?? '') }}" 
                                           placeholder="Digite o seu apelido" required>
                                    @error('apelido')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="dataNasc" class="required">Data de Nascimento</label>
                                    <input type="date" id="dataNasc" name="dataNasc" class="form-control" 
                                           value="{{ old('dataNasc', $dadosCandidato['dataNasc'] ?? '') }}" required>
                                    @error('dataNasc')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="sexo" class="required">Sexo</label>
                                    <select id="sexo" name="sexo" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        <option value="Masculino" {{ (old('sexo', $dadosCandidato['sexo'] ?? '') == 'Masculino') ? 'selected' : '' }}>Masculino</option>
                                        <option value="Feminino" {{ (old('sexo', $dadosCandidato['sexo'] ?? '') == 'Feminino') ? 'selected' : '' }}>Feminino</option>
                                    </select>
                                    @error('sexo')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="required">Estado Civil</label>
                                    <div class="radio-group" id="estadoCivilGroup">
                                        @php
                                            $estadoCivilAtual = old('estdCivil', $dadosCandidato['estdCivil'] ?? '');
                                        @endphp
                                        @foreach($estadosCivis as $ec)
                                            @php
                                                $isSelected = $estadoCivilAtual == $ec;
                                            @endphp
                                        <div class="radio-option">
                                            <input type="radio" name="estdCivil" value="{{ $ec }}" 
                                                   id="estdCivil_{{ $ec }}" 
                                                   {{ $isSelected ? 'checked' : '' }} required>
                                            <label for="estdCivil_{{ $ec }}" class="radio-label">
                                                {{ $ec }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @error('estdCivil')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nacionalidade" class="required">Nacionalidade</label>
                                    <select id="nacionalidade" name="nacionalidade" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($nacionalidades as $n)
                                            <option value="{{ $n }}" {{ (old('nacionalidade', $dadosCandidato['nacionalidade'] ?? '') == $n) ? 'selected' : '' }}>
                                                {{ $n }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('nacionalidade')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="tipoDocument" class="required">Tipo de Documento</label>
                                    <select id="tipoDocument" name="tipoDocument" class="form-control" required onchange="toggleDocumentFields()">
                                        <option value="">Selecione...</option>
                                        @foreach($tiposDocumento as $td)
                                            <option value="{{ $td }}" {{ (old('tipoDocument', $dadosCandidato['tipoDocument'] ?? '') == $td) ? 'selected' : '' }}>
                                                {{ $td }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tipoDocument')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="documentID" class="required">Número do Documento</label>
                                    <input type="text" id="documentID" name="documentID" class="form-control" 
                                           value="{{ old('documentID', $dadosCandidato['documentID'] ?? '') }}" 
                                           placeholder="Selecione primeiro o tipo de documento" disabled required>
                                    @error('documentID')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Seção 2: Localização -->
                        <div class="form-section" id="section2">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h2 class="section-title">Localização e Residência</h2>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle alert-icon"></i>
                                <div>Actualize os seus dados de localização e residência.</div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="provNasc" class="required">Província de Nascimento</label>
                                    <select id="provNasc" name="provNasc" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($provincias as $p)
                                            <option value="{{ $p['id'] }}" {{ (old('provNasc', $dadosCandidato['provNasc'] ?? '') == $p['id']) ? 'selected' : '' }}>
                                                {{ $p['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('provNasc')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="provResi" class="required">Província de Residência</label>
                                    <select id="provResi" name="provResi" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($provincias as $p)
                                            <option value="{{ $p['id'] }}" {{ (old('provResi', $dadosCandidato['provResi'] ?? '') == $p['id']) ? 'selected' : '' }}>
                                                {{ $p['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('provResi')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="provCandi" class="required">Local de Candidatura</label>
                                    <select id="provCandi" name="provCandi" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($locaisCandidatura as $lc)
                                            <option value="{{ $lc['id'] }}" {{ (old('provCandi', $dadosCandidato['provCandi'] ?? '') == $lc['id']) ? 'selected' : '' }}>
                                                {{ $lc['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('provCandi')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="deleg" class="required">Delegação</label>
                                    <select id="deleg" name="deleg" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($delegacoes as $d)
                                            <option value="{{ $d['id'] }}" {{ (old('deleg', $dadosCandidato['deleg'] ?? '') == $d['id']) ? 'selected' : '' }}>
                                                {{ $d['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('deleg')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Seção 3: Formação -->
                        <div class="form-section" id="section3">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h2 class="section-title">Formação e Cursos</h2>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle alert-icon"></i>
                                <div>Actualize os seus dados de formação e opções de curso.</div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="escolaPu" class="required">Escola de Conclusão</label>
                                    <select id="escolaPu" name="escolaPu" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($escolasPre as $ep)
                                            <option value="{{ $ep['id'] }}" {{ (old('escolaPu', $dadosCandidato['escolaPu'] ?? '') == $ep['id']) ? 'selected' : '' }}>
                                                {{ $ep['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('escolaPu')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="secao" class="required">Secção</label>
                                    <select id="secao" name="secao" class="form-control" required>
                                        <option value="">Selecione a secção...</option>
                                        @foreach($secoes as $secao)
                                            <option value="{{ $secao }}" {{ (old('secao', $dadosCandidato['secao'] ?? '') == $secao) ? 'selected' : '' }}>
                                                {{ $secao }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('secao')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="regime" class="required">Regime de Estudo</label>
                                <select id="regime" name="regime" class="form-control" required>
                                    <option value="">Selecione...</option>
                                    @foreach($regimes as $r)
                                        <option value="{{ $r['id'] }}" {{ (old('regime', $dadosCandidato['regime'] ?? '') == $r['id']) ? 'selected' : '' }}>
                                            {{ $r['designacao'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('regime')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="opcao1" class="required">1ª Opção de Curso</label>
                                    <select id="opcao1" name="opcao1" class="form-control" required>
                                        <option value="">Selecione...</option>
                                        @foreach($cursos as $c)
                                            <option value="{{ $c['id'] }}" {{ (old('opcao1', $dadosCandidato['opcao1'] ?? '') == $c['id']) ? 'selected' : '' }}>
                                                {{ $c['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('opcao1')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="opcao2">2ª Opção de Curso (Opcional)</label>
                                    <select id="opcao2" name="opcao2" class="form-control">
                                        <option value="">Selecione...</option>
                                        @foreach($cursos as $c)
                                            <option value="{{ $c['id'] }}" {{ (old('opcao2', $dadosCandidato['opcao2'] ?? '') == $c['id']) ? 'selected' : '' }}>
                                                {{ $c['designacao'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('opcao2')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Navegação entre seções -->
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                                <i class="fas fa-arrow-left"></i>
                                Anterior
                            </button>
                            <a href="/candidato/dashboard" class="btn btn-outline">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </a>
                            <button type="button" class="btn btn-primary" id="nextBtn">
                                Próximo
                                <i class="fas fa-arrow-right"></i>
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">
                                <i class="fas fa-save"></i>
                                Guardar Alterações
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </main>
    </div>

    <script>
        // Sistema de navegação por steps
        let currentStep = 1;
        const totalSteps = 3;

        function updateProgress() {
            // Atualizar steps
            document.querySelectorAll('.step').forEach((step, index) => {
                if (index + 1 <= currentStep) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });

            // Atualizar barra de progresso
            const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;

            // Mostrar/ocultar seções
            document.querySelectorAll('.form-section').forEach((section, index) => {
                if (index + 1 === currentStep) {
                    section.classList.add('active');
                } else {
                    section.classList.remove('active');
                }
            });

            // Atualizar botões
            document.getElementById('prevBtn').style.display = currentStep > 1 ? 'flex' : 'none';
            document.getElementById('nextBtn').style.display = currentStep < totalSteps ? 'flex' : 'none';
            document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'flex' : 'none';
        }

        function validateStep(step) {
            const section = document.getElementById(`section${step}`);
            const inputs = section.querySelectorAll('input[required], select[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('shake');
                    setTimeout(() => input.classList.remove('shake'), 500);
                } else {
                    input.classList.remove('shake');
                }
            });

            return isValid;
        }

        // Função para campos de documento
        function toggleDocumentFields() {
            const tipoDocument = document.getElementById('tipoDocument');
            const documentID = document.getElementById('documentID');
            
            if (!tipoDocument || !documentID) {
                console.error('Elementos do documento não encontrados');
                return;
            }
            
            if (tipoDocument.value) {
                documentID.disabled = false;
                
                switch(tipoDocument.value) {
                    case 'Bilhete de Identidade':
                        documentID.placeholder = 'Digite o número do BI';
                        break;
                    case 'Passaporte':
                        documentID.placeholder = 'Digite o número do passaporte';
                        break;
                    case 'Carta de Condução':
                        documentID.placeholder = 'Digite o número da carta de condução';
                        break;
                    case 'Outro':
                        documentID.placeholder = 'Digite o número do documento';
                        break;
                    default:
                        documentID.placeholder = 'Digite o número do documento';
                }
            } else {
                documentID.disabled = true;
                documentID.value = '';
                documentID.placeholder = 'Selecione primeiro o tipo de documento';
            }
        }

        // Destacar campos alterados
        function highlightChangedFields() {
            const originalValues = @json($dadosCandidato ?? []);
            const form = document.getElementById('formActualizacao');
            
            form.querySelectorAll('input, select').forEach(field => {
                const fieldName = field.name;
                const currentValue = field.value;
                const originalValue = originalValues[fieldName];
                
                if (originalValue !== undefined && currentValue != originalValue) {
                    field.classList.add('updated-field');
                    
                    // Remover destaque após 3 segundos
                    setTimeout(() => {
                        field.classList.remove('updated-field');
                    }, 3000);
                }
            });
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar
            updateProgress();
            toggleDocumentFields();

            // Reabilitar campo do documento se já houver um valor
            const documentID = document.getElementById('documentID');
            if (documentID && documentID.value && document.getElementById('tipoDocument').value) {
                documentID.disabled = false;
            }

            // Navegação
            document.getElementById('nextBtn').addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    currentStep++;
                    updateProgress();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });

            document.getElementById('prevBtn').addEventListener('click', function() {
                currentStep--;
                updateProgress();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Submissão do formulário
            const formActualizacao = document.getElementById('formActualizacao');
            const submitBtn = document.getElementById('submitBtn');
            
            if (formActualizacao && submitBtn) {
                formActualizacao.addEventListener('submit', function(e) {
                    if (!validateStep(currentStep)) {
                        e.preventDefault();
                        return;
                    }
                    
                    // Destacar campos alterados
                    highlightChangedFields();
                    
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="btn-loading"></span> A guardar...';
                    submitBtn.classList.add('btn-loading');
                });
            }

            // Validação em tempo real e destaque de alterações
            document.querySelectorAll('.form-control').forEach(input => {
                // Validação
                input.addEventListener('blur', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.classList.add('shake');
                        setTimeout(() => this.classList.remove('shake'), 500);
                    }
                });
                
                // Destaque de alterações
                input.addEventListener('change', function() {
                    this.classList.add('updated-field');
                    setTimeout(() => {
                        this.classList.remove('updated-field');
                    }, 2000);
                });
            });

            console.log('✅ Formulário de atualização carregado com sucesso!');
        });
    </script>
</body>
</html>