<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentos - Sistema de Candidatura</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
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
            flex-wrap: wrap;
            gap: 1rem;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #3a56d4;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
        }

        .grid-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #2d3748;
        }

        .card-title i {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #4a5568;
        }

        .form-select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background-color: white;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .file-upload {
            border: 2px dashed #e9ecef;
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        .file-upload:hover {
            border-color: var(--primary);
            background-color: #f8f9ff;
        }

        .file-upload i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .file-upload p {
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .file-upload small {
            color: #6c757d;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #3a56d4;
        }

        .documents-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .document-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid;
            transition: transform 0.2s ease;
        }

        .document-item:hover {
            transform: translateX(4px);
        }

        .document-item.aprovado {
            border-left-color: var(--success);
        }

        .document-item.pendente {
            border-left-color: var(--warning);
        }

        .document-item.rejeitado {
            border-left-color: var(--danger);
        }

        .document-info {
            flex: 1;
        }

        .document-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .document-meta {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .document-status {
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

        .flash-message {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            border: 1px solid;
        }

        .flash-message.success {
            background-color: #e8f5e8;
            color: var(--success);
            border-color: var(--success);
        }

        .flash-message.error {
            background-color: #fde8e8;
            color: var(--danger);
            border-color: var(--danger);
        }

        .no-documents {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
            font-style: italic;
        }

        #fileName {
            margin-top: 10px;
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .grid-layout {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .container {
                padding: 1rem;
            }
            
            .card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="/candidato/dashboard" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Voltar ao Dashboard
            </a>
            <h1 class="page-title">Gestão de Documentos</h1>
        </div>

       
        @if(session('success'))
            <div class="flash-message success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="flash-message error">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <div class="grid-layout">
          
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-upload"></i>
                    Upload de Documentos
                </h2>

                <form action="/candidato/documentos" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Tipo de Documento</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Selecione o tipo...</option>
                            <option value="bi">Bilhete de Identidade</option>
                            <option value="certificado">Certificado de Habilitações</option>
                            <option value="foto">Fotografia</option>
                            <option value="outro">Outro Documento</option>
                        </select>
                        @error('tipo')
                            <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Documento</label>
                        <div class="file-upload" onclick="document.getElementById('documento').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Clique para fazer upload do documento</p>
                            <small>Formatos: PDF, JPG, PNG (max. 5MB)</small>
                            <input type="file" name="documento" id="documento" class="file-input" accept=".pdf,.jpg,.jpeg,.png" required style="display: none;">
                        </div>
                        <div id="fileName"></div>
                        @error('documento')
                            <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Documento
                    </button>
                </form>
            </div>

         
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-folder-open"></i>
                    Meus Documentos
                </h2>

                <div class="documents-list">
                    @if(empty($documentos))
                        <div class="no-documents">
                            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; color: #e9ecef;"></i>
                            <p>Nenhum documento enviado.</p>
                            <small>Faça upload dos seus documentos usando o formulário ao lado.</small>
                        </div>
                    @else
                        @foreach($documentos as $documento)
                            <div class="document-item {{ $documento['status'] ?? 'pendente' }}">
                                <div class="document-info">
                                    <div class="document-name">
                                        {{ $documento['nome_arquivo'] }}
                                    </div>
                                    <div class="document-meta">
                                        <strong>Tipo:</strong> {{ ucfirst($documento['tipo']) }} | 
                                        <strong>Data:</strong> {{ \Carbon\Carbon::parse($documento['created_at'])->format('d/m/Y H:i') }} |
                                        <strong>Tamanho:</strong> {{ number_format($documento['tamanho'] / 1024, 2) }} KB
                                    </div>
                                    @if(!empty($documento['observacoes']))
                                        <div class="document-meta" style="margin-top: 0.5rem;">
                                            <strong>Observações:</strong> {{ $documento['observacoes'] }}
                                        </div>
                                    @endif
                                </div>
                                <div class="document-status status-{{ $documento['status'] ?? 'pendente' }}">
                                    {{ ucfirst($documento['status'] ?? 'pendente') }}
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
     
        document.getElementById('documento').addEventListener('change', function(e) {
            const fileInput = e.target;
            const fileNameDiv = document.getElementById('fileName');
            
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
                
                fileNameDiv.innerHTML = `
                    <i class="fas fa-file"></i>
                    <strong>Arquivo selecionado:</strong> ${file.name}
                    <br>
                    <small>Tamanho: ${fileSize} MB</small>
                `;
            } else {
                fileNameDiv.innerHTML = '';
            }
        });

    
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('documento');
            const tipoSelect = document.querySelector('select[name="tipo"]');
            const submitBtn = this.querySelector('button[type="submit"]');
            
          
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
            
            if (!fileInput.files.length) {
                e.preventDefault();
                alert('Por favor, selecione um arquivo.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Documento';
                return;
            }
            
            if (!tipoSelect.value) {
                e.preventDefault();
                alert('Por favor, selecione o tipo de documento.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Documento';
                return;
            }

           
            const file = fileInput.files[0];
            if (file.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('O arquivo é muito grande. Tamanho máximo: 5MB.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Documento';
                return;
            }

         
            const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
            if (!allowedTypes.includes(file.type)) {
                e.preventDefault();
                alert('Tipo de arquivo não permitido. Use PDF, JPEG ou PNG.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Documento';
                return;
            }
        });

      
        document.querySelector('.file-upload').addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = 'var(--primary)';
            this.style.backgroundColor = '#f8f9ff';
        });

        document.querySelector('.file-upload').addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e9ecef';
            this.style.backgroundColor = 'transparent';
        });
    </script>
</body>
</html>