<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use App\Models\DashboardModel;
use App\Models\Inscricao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class EstadoController extends Controller
{
    private $dashboardModel;
    private $inscricaoModel;

    public function __construct()
    {
        $this->dashboardModel = new DashboardModel();
        $this->inscricaoModel = new Inscricao();
    }

    public function showEstado()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        try {
           
            $dadosCandidato = $this->dashboardModel->getCandidatoData($user->id);
            
          
            $statusPagamento = $this->dashboardModel->getStatusPagamento($user->id);
            
          
            $documentosStatus = $this->dashboardModel->getDocumentosStatus($user->id);
            
           
            $progresso = $this->dashboardModel->calcularProgressoCandidatura($user->id);
            
         
            $proximosPassos = $this->calcularProximosPassos(
                $statusPagamento, 
                $documentosStatus, 
                $progresso
            );

            return view('estado.consultar', [
                'dadosCandidato' => $dadosCandidato,
                'statusPagamento' => $statusPagamento,
                'documentosStatus' => $documentosStatus,
                'progresso' => $progresso,
                'proximosPassos' => $proximosPassos
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar estado: " . $e->getMessage());
            Session::flash('error', 'Erro ao carregar estado da candidatura.');
            return redirect('/candidato/dashboard');
        }
    }

    private function calcularProximosPassos(array $pagamento, array $documentos, int $progresso): array
    {
        $passos = [];

       
        if ($progresso > 0) {
            $passos[] = [
                'titulo' => 'Inscrição Completa',
                'status' => 'concluido',
                'descricao' => 'Sua inscrição foi submetida com sucesso',
                'icone' => 'check-circle'
            ];
        } else {
            $passos[] = [
                'titulo' => 'Completar Inscrição',
                'status' => 'pendente',
                'descricao' => 'Complete o formulário de inscrição',
                'icone' => 'edit',
                'acao' => '/candidato/inscricao'
            ];
        }

     
        if ($documentos['total'] >= 3 && $documentos['aprovados'] >= 2) {
            $passos[] = [
                'titulo' => 'Documentos Entregues',
                'status' => 'concluido',
                'descricao' => 'Documentos enviados e aprovados',
                'icone' => 'file-check'
            ];
        } else {
            $passos[] = [
                'titulo' => 'Enviar Documentos',
                'status' => $documentos['total'] > 0 ? 'andamento' : 'pendente',
                'descricao' => $documentos['total'] > 0 ? 
                    'Aguardando aprovação de documentos' : 
                    'Envie os documentos necessários',
                'icone' => 'file-upload',
                'acao' => '/candidato/documentos'
            ];
        }

     
        if ($pagamento['aprovados'] > 0) {
            $passos[] = [
                'titulo' => 'Pagamento Aprovado',
                'status' => 'concluido',
                'descricao' => 'Taxa de candidatura paga',
                'icone' => 'credit-card'
            ];
        } else {
            $passos[] = [
                'titulo' => 'Efetuar Pagamento',
                'status' => $pagamento['total'] > 0 ? 'andamento' : 'pendente',
                'descricao' => $pagamento['total'] > 0 ? 
                    'Pagamento em análise' : 
                    'Pague a taxa de candidatura',
                'icone' => 'credit-card',
                'acao' => '/candidato/pagamentos'
            ];
        }

      
        if ($progresso >= 90) {
            $passos[] = [
                'titulo' => 'Aguardar Exames',
                'status' => 'futuro',
                'descricao' => 'Calendarização será publicada em breve',
                'icone' => 'calendar'
            ];

            $passos[] = [
                'titulo' => 'Resultados',
                'status' => 'futuro',
                'descricao' => 'Consulta dos resultados finais',
                'icone' => 'clipboard-list'
            ];
        }

        return $passos;
    }
}