<?php

namespace App\Http\Controllers;

use App\Models\DashboardModel;
use App\Models\Inscricao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private $dashboardModel;
    private $inscricaoModel;

    public function __construct()
    {
        $this->dashboardModel = new DashboardModel();
        $this->inscricaoModel = new Inscricao();
    }

    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            Session::flash('error', "Sessão expirada. Faça login novamente.");
            return redirect('/login');
        }

     
        if ($user->user_role === 'admin') {
            return redirect('/admin/dashboard');
        }

        
        $inscricao = $this->inscricaoModel->findByUserId($user->id);

        if ($inscricao && $inscricao->isCompleta()) {
			
			return $this->candidatoDashboard();
		}

		
		return $this->userDashboard();
    }

    public function candidatoDashboard()
    {
       
        $this->checkAccess('user');
        
        $user = Auth::user();
        $userId = $user->id;
        $usuarioNome = $user->nome ?? 'Candidato';

        try {
            
            $dadosInscricao = $this->inscricaoModel->findByUserId($userId);
            
            if (!$dadosInscricao) {
                
                Session::flash('info', 'Complete sua inscrição para acessar o dashboard.');
                return redirect('/inscricao');
            }

           
            $statusPagamento   = $this->dashboardModel->getStatusPagamento($userId);
            $documentosStatus  = $this->dashboardModel->getDocumentosStatus($userId);
            $progresso         = $this->dashboardModel->calcularProgressoCandidatura($userId);
            $eventos           = $this->dashboardModel->getProximosEventos();
            $notificacoes      = $this->dashboardModel->getNotificacoes($userId);

           
            $viewData = $this->prepareCandidatoView(
                $dadosInscricao,
                $statusPagamento,
                $documentosStatus,
                $progresso,
                $eventos,
                $notificacoes,
                $usuarioNome
            );

            return view('dashboard.candidato_completo', $viewData);

        } catch (\Exception $e) {
            Log::error("Erro no dashboard do candidato: " . $e->getMessage());
            Session::flash("error", "Erro ao carregar o dashboard.");
            return redirect('/login');
        }
    }

    public function adminDashboard()
    {
        $this->checkAccess('admin');
        
        $user = Auth::user();
        $usuarioNome = $user->nome ?? 'Administrador';
        
       
        $dadosAdmin = [
            'total_candidatos' => 1250,
            'inscricoes_hoje' => 23,
            'pagamentos_pendentes' => 45,
            'documentos_analise' => 67
        ];
        
        return view('dashboard.admin', [
            'usuarioNome' => $usuarioNome,
            'dadosAdmin' => $dadosAdmin
        ]);
    }

    public function userDashboard()
    {
        $this->checkAccess('user');
        
        $user = Auth::user();
        $usuarioNome = $user->nome ?? 'Usuário';

       
        $statusPagamento   = $this->dashboardModel->getStatusPagamento($user->id);
        $documentosStatus  = $this->dashboardModel->getDocumentosStatus($user->id);
        $progresso         = $this->dashboardModel->calcularProgressoCandidatura($user->id);
        $eventos           = $this->dashboardModel->getProximosEventos();
        $notificacoes      = $this->dashboardModel->getNotificacoes($user->id);

        $pagamentoFeito = $statusPagamento['aprovados'] > 0;
        $statusPagamentoTxt = $pagamentoFeito ? 'Pago' : 'Pendente';

        $links = [
            'dashboard'        => '/candidato/dashboard',
            'actualizar_dados' => '/inscricao/actualizar',
            'pagamentos'       => '/candidato/pagamentos',
            'consultar_estado' => '/candidato/estado',
            'resultados'       => '/candidato/resultados',
            'documentos'       => '/candidato/documentos',
            'configuracoes'    => '/candidato/configuracoes',
            'logout'           => '/logout',
        ];

        return view('dashboard.user', [
            'usuarioNome'      => $usuarioNome,
            'links'            => $links,
            'statusPagamento'  => $statusPagamentoTxt,
            'documentosStatus' => $documentosStatus,
            'progresso'        => $progresso,
            'eventos'          => $eventos,
            'notificacoes'     => $notificacoes,
            'pagamentoFeito'   => $pagamentoFeito,
        ]);
    }

    public function getDashboardData(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Não autenticado'], 401);
        }

      
        if (($user->user_role ?? null) !== 'user') {
            return response()->json(['error' => 'Acesso negado'], 403);
        }

        try {
            $data = [
                'progresso'    => $this->dashboardModel->calcularProgressoCandidatura($user->id),
                'pagamentos'   => $this->dashboardModel->getStatusPagamento($user->id),
                'documentos'   => $this->dashboardModel->getDocumentosStatus($user->id),
                'eventos'      => $this->dashboardModel->getProximosEventos(),
                'notificacoes' => $this->dashboardModel->getNotificacoes($user->id)
            ];

            return response()->json([
                'success' => true, 
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar dados do dashboard: " . $e->getMessage());
            return response()->json([
                'error' => 'Erro ao carregar dados: ' . $e->getMessage()
            ], 500);
        }
    }

    private function prepareCandidatoView(
        $dadosInscricao,
        array $statusPagamento,
        array $documentosStatus,
        int $progresso,
        array $eventos,
        array $notificacoes,
        string $usuarioNome
    ): array {

        $pagamentoFeito = $statusPagamento['aprovados'] > 0;
        $statusPagamentoTxt = $pagamentoFeito ? 'Pago' : 'Pendente';
        $badgePagamentos = $pagamentoFeito ? 'concluido' : 'pendente';

        return [
            'usuarioNome'     => $usuarioNome,
            'dadosInscricao'  => $dadosInscricao,
            'statusPagamento' => $statusPagamentoTxt,
            'classePagamento' => $pagamentoFeito ? 'card-success' : 'card-warning',
            'pagamentoFeito'  => $pagamentoFeito,
            'documentosStatus'=> $documentosStatus,
            'progresso'       => $progresso,
            'eventos'         => $eventos,
            'notificacoes'    => $notificacoes,
            'badgePagamentos' => $badgePagamentos,
            'links' => [
                'dashboard'        => '/candidato/dashboard',
                'actualizar_dados' => '/inscricao/actualizar',
                'pagamentos'       => '/candidato/pagamentos',
                'consultar_estado' => '/candidato/estado',
                'resultados'       => '/candidato/resultados',
                'documentos'       => '/candidato/documentos',
                'configuracoes'    => '/candidato/configuracoes',
                'logout'           => '/logout'
            ]
        ];
    }

    private function checkAccess(string $requiredRole): void
    {
        $user = Auth::user();

        if (!$user || $user->user_role !== $requiredRole) {
            Session::flash('error', "Acesso negado. Permissão insuficiente.");
            abort(403);
        }
    }
}