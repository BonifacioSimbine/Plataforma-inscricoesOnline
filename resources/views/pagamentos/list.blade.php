<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamentos - Sistema de Candidatura</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --primary-light: #eef2ff;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --white: #ffffff;
            --border-radius: 12px;
            --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fb;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary);
            color: var(--white);
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background-color: var(--primary-dark);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            text-align: center;
            flex: 1;
        }

        .grid-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title i {
            color: var(--primary);
        }

      
        .payment-info-card {
            background: linear-gradient(135deg, var(--primary-light) 0%, #f8f9ff 100%);
            border-left: 4px solid var(--primary);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: #6c757d;
        }

        .info-value {
            font-weight: 600;
            color: var(--dark);
        }

        .taxa-value {
            font-size: 1.5rem;
            color: var(--primary);
            font-weight: 700;
        }

      
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-select, .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .radio-group {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .radio-option {
            flex: 1;
        }

        .radio-input {
            display: none;
        }

        .radio-label {
            display: block;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .radio-input:checked + .radio-label {
            border-color: var(--primary);
            background-color: var(--primary-light);
            color: var(--primary);
            font-weight: 600;
        }

        .file-upload {
            border: 2px dashed #e9ecef;
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: var(--primary);
            background-color: var(--primary-light);
        }

        .file-input {
            display: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            width: 100%;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

     
        .payments-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .payment-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid;
        }

        .payment-item.aprovado {
            border-left-color: var(--success);
        }

        .payment-item.pendente {
            border-left-color: var(--warning);
        }

        .payment-item.rejeitado {
            border-left-color: var(--danger);
        }

        .payment-info {
            flex: 1;
        }

        .payment-ref {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .payment-details {
            display: flex;
            gap: 1rem;
            font-size: 0.875rem;
            color: #6c757d;
        }

        .payment-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-aprovado {
            background-color: #e8f5e8;
            color: var(--success);
        }

        .status-pendente {
            background-color: #fff8e1;
            color: var(--warning);
        }

        .status-rejeitado {
            background-color: #fde8e8;
            color: var(--danger);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Alertas */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-success {
            background-color: #e8f5e8;
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background-color: #fde8e8;
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background-color: #fff8e1;
            color: var(--warning);
            border-left: 4px solid var(--warning);
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .grid-layout {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .payment-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .payment-details {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .radio-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Cabeçalho -->
        <div class="header">
            <a href="/candidato/dashboard" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Voltar ao Dashboard
            </a>
            <h1 class="page-title">Gestão de Pagamentos</h1>
            <div></div> 
        </div>

       
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <div class="grid-layout">
         
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-credit-card"></i>
                    Efectuar Pagamento
                </h2>

                <form action="/candidato/pagamentos/processar" method="POST" enctype="multipart/form-data" id="paymentForm">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Valor a Pagar</label>
                        <div class="info-value taxa-value">
                            {{ number_format($taxaCandidatura, 2, ',', ' ') }} MT
                        </div>
                        <small style="color: #6c757d;">Taxa de candidatura</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Método de Pagamento</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="metodo" value="numerario" id="numerario" class="radio-input" required>
                                <label for="numerario" class="radio-label">
                                    <i class="fas fa-money-bill-wave"></i><br>
                                    Numerário
                                </label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="metodo" value="transferencia" id="transferencia" class="radio-input">
                                <label for="transferencia" class="radio-label">
                                    <i class="fas fa-university"></i><br>
                                    Transferência
                                </label>
                            </div>
                        </div>
                        @error('metodo')
                            <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" id="comprovativo-section" style="display: none;">
                        <label class="form-label">Comprovativo de Transferência</label>
                        <div class="file-upload" onclick="document.getElementById('comprovativo').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Clique para fazer upload do comprovativo</p>
                            <small>Formatos aceites: PDF, JPG, PNG (max. 2MB)</small>
                            <input type="file" name="comprovativo" id="comprovativo" class="file-input" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div id="file-name" style="margin-top: 0.5rem; font-size: 0.875rem; color: #6c757d;"></div>
                        @error('comprovativo')
                            <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <input type="hidden" name="valor" value="{{ $taxaCandidatura }}">

                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        Submeter Pagamento
                    </button>
                </form>
            </div>

           
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-history"></i>
                    Histórico de Pagamentos
                </h2>

                <div class="payments-list">
                    @if(empty($pagamentos))
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <h3>Nenhum pagamento encontrado</h3>
                            <p>Realize o seu primeiro pagamento para ver o histórico aqui.</p>
                        </div>
                    @else
                        @foreach($pagamentos as $pagamento)
                            <div class="payment-item {{ $pagamento['status'] ?? 'pendente' }}">
                                <div class="payment-info">
                                    <div class="payment-ref">Referência: {{ $pagamento['referencia'] }}</div>
                                    <div class="payment-details">
                                        <span>Valor: {{ number_format($pagamento['valor'], 2, ',', ' ') }} MT</span>
                                        <span>Método: {{ ucfirst($pagamento['metodo']) }}</span>
                                        <span>Data: {{ \Carbon\Carbon::parse($pagamento['created_at'])->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @if(!empty($pagamento['observacoes']))
                                        <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #6c757d;">
                                            Observações: {{ $pagamento['observacoes'] }}
                                        </div>
                                    @endif
                                </div>
                                <div class="payment-status status-{{ $pagamento['status'] ?? 'pendente' }}">
                                    {{ ucfirst($pagamento['status'] ?? 'pendente') }}
                                </div>
                                @if($pagamento['metodo'] === 'transferencia' && !empty($pagamento['comprovativo_path']))
                                    <a href="/candidato/pagamentos/comprovativo/{{ $pagamento['id'] }}" 
                                       class="btn" 
                                       style="background: #e9ecef; color: #333; padding: 0.5rem 1rem; margin-top: 0.5rem;">
                                        <i class="fas fa-download"></i>
                                        Comprovativo
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        
        <div class="card payment-info-card" style="margin-top: 2rem;">
            <h2 class="card-title">
                <i class="fas fa-info-circle"></i>
                Informações Importantes
            </h2>
            <div class="info-item">
                <span class="info-label">Prazo para Pagamento:</span>
                <span class="info-value">30 dias após a inscrição</span>
            </div>
            <div class="info-item">
                <span class="info-label">Dados para Transferência:</span>
                <span class="info-value">
                    Banco: BIM<br>
                    Conta: 123456789<br>
                    NIB: 0008.1234.12345678901.45<br>
                    Beneficiário: Universidade Example
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Contacto para Suporte:</span>
                <span class="info-value">suporte@universidade.edu.mz | +258 84 123 4567</span>
            </div>
        </div>
    </div>

    <script>
      
        document.querySelectorAll('input[name="metodo"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const comprovativoSection = document.getElementById('comprovativo-section');
                const comprovativoInput = document.getElementById('comprovativo');
                
                if (this.value === 'transferencia') {
                    comprovativoSection.style.display = 'block';
                    comprovativoInput.required = true;
                } else {
                    comprovativoSection.style.display = 'none';
                    comprovativoInput.required = false;
                    comprovativoInput.value = '';
                    document.getElementById('file-name').textContent = '';
                }
            });
        });

       
        document.getElementById('comprovativo').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || '';
            document.getElementById('file-name').textContent = fileName ? `Ficheiro selecionado: ${fileName}` : '';
        });

      
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const metodo = document.querySelector('input[name="metodo"]:checked');
            const comprovativo = document.getElementById('comprovativo');
            const submitBtn = document.getElementById('submitBtn');
            
           
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando...';
            
            if (!metodo) {
                e.preventDefault();
                alert('Por favor, selecione um método de pagamento.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submeter Pagamento';
                return;
            }

            if (metodo.value === 'transferencia' && !comprovativo.files[0]) {
                e.preventDefault();
                alert('Para pagamento por transferência, é necessário anexar o comprovativo.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submeter Pagamento';
                return;
            }

            // Validar tamanho do arquivo se for transferência
            if (metodo.value === 'transferencia' && comprovativo.files[0]) {
                const file = comprovativo.files[0];
                if (file.size > 2 * 1024 * 1024) { // 2MB
                    e.preventDefault();
                    alert('O comprovativo é muito grande. Tamanho máximo: 2MB.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submeter Pagamento';
                    return;
                }
            }
        });

       
        const fileUpload = document.querySelector('.file-upload');
        if (fileUpload) {
            fileUpload.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = 'var(--primary)';
                this.style.backgroundColor = 'var(--primary-light)';
            });

            fileUpload.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.style.borderColor = '#e9ecef';
                this.style.backgroundColor = 'transparent';
            });
        }
    </script>
</body>
</html>