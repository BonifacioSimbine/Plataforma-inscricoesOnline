<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminDashboardModel;
use App\Models\usuarios;
use App\Models\Candidatos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
/**
 * @method void middleware(string|array $middleware, array $options = [])
 */
class AdminDashboardController extends Controller
{
    private AdminDashboardModel $dashboardModel;

    public function __construct()
{
    $this->dashboardModel = new AdminDashboardModel();
}

    private function ensureAdminAccess(): void
    {
        $user = Auth::user();
        if (!$user || ($user->user_role ?? null) !== 'admin') {
            abort(403, 'Acesso negado. Apenas administradores.');
        }
    }

    public function showDashboard()
    {
        $this->ensureAdminAccess();

        try {
            $estatisticas = $this->dashboardModel->getEstatisticas();
            $pendentes = $this->dashboardModel->getCandidatosPendentes();
            $mudancas = $this->dashboardModel->calcularMudancasReais();

            return view('admin.dashboard', [
                'usuarioNome' => Auth::user()->nome ?? 'Administrador',
                'estatisticas' => $estatisticas,
                'pendentes' => $pendentes,
                'mudancas' => $mudancas
            ]);

        } catch (\Exception $e) {
            Log::error("Erro crítico no dashboard admin: " . $e->getMessage());
            
            return view('dashboard.admin', [
                'usuarioNome' => Auth::user()->nome ?? 'Administrador',
                'estatisticas' => $this->dashboardModel->getEstatisticasPadrao(),
                'pendentes' => [],
                'mudancas' => []
            ]);
        }
    }

    public function manageCandidatos(Request $request)
    {
		$this->ensureAdminAccess();
        $page = $request->get('page', 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $status = $request->get('status', 'todos');

        $query = Candidatos::with([
            'provinciaNascimento',
            'provinciaResidencia', 
            'cursoOpcao1',
            'cursoOpcao2',
            'regime',
            'delegacao',
            'usuario'
        ]);

        if ($status !== 'todos') {
            $query->where('status', $status);
        }

        $candidatos = $query->orderBy('created_at', 'DESC')
                           ->skip($offset)
                           ->take($limit)
                           ->get();

        $totalCandidatos = $query->count();
        $totalPages = ceil($totalCandidatos / $limit);

        return view('admin.candidatos', [
            'usuario_nome' => Auth::user()->nome ?? 'Administrador',
            'candidatos' => $candidatos,
            'pagina_atual' => $page,
            'total_paginas' => $totalPages,
            'status_filtro' => $status
        ]);
    }

    public function manageAuxiliares(Request $request)
    {
		$this->ensureAdminAccess();
        $tabela = $request->get('tabela', 'cursos');

        // TODO: implementar quando modelos auxiliares (Curso, Faculdade, Provincia, etc.) estiverem prontos
        $data = [
            'usuario_nome' => Auth::user()->nome ?? 'Administrador',
            'faculdades' => [],
            'provincias' => [],
            'cursos' => [],
            'delegacoes' => [],
            'escolas' => [],
            'regimes' => [],
            'tabela_ativa' => $tabela
        ];

        return view('admin.auxiliares', $data);
    }

    public function manageUsuarios()
    {
		$this->ensureAdminAccess();
        $usuarios = usuarios::query()
                       ->orderBy('created_at', 'DESC')
                       ->get();

        return view('admin.usuarios', [
            'usuario_nome' => Auth::user()->nome ?? 'Administrador',
            'usuarios' => $usuarios,
            'roles' => []
        ]);
    }

    public function manageResultados(Request $request)
    {
		$this->ensureAdminAccess();
        $filtro_curso = $request->get('curso', '');
        $filtro_classificacao = $request->get('classificacao', '');

        $query = Candidatos::with(['cursoOpcao1', 'resultado'])
                         ->select('candidatos.*');

        if ($filtro_curso) {
            $query->where('opcao1', $filtro_curso);
        }

        if ($filtro_classificacao === 'aprovados') {
            $query->whereHas('resultado', function($q) {
                $q->where('status', 'aprovado');
            });
        } elseif ($filtro_classificacao === 'reprovados') {
            $query->whereHas('resultado', function($q) {
                $q->where('status', 'reprovado');
            });
        }

        $resultados = $query->orderBy(DB::raw('resultados.nota_final IS NULL'), 'ASC')
                           ->orderBy('resultados.nota_final', 'DESC')
                           ->orderBy('candidatos.created_at', 'DESC')
                           ->get();

        return view('admin.resultados', [
            'usuario_nome' => Auth::user()->nome ?? 'Administrador',
            'resultados' => $resultados,
            'cursos' => [],
            'filtro_curso' => $filtro_curso,
            'filtro_classificacao' => $filtro_classificacao
        ]);
    }

    public function manageConfig()
    {
		$this->ensureAdminAccess();
        return view('admin.config', [
            'usuario_nome' => Auth::user()->nome ?? 'Administrador',
            'configuracoes' => []
        ]);
    }

 

    public function getEstatisticasAPI()
    {
        try {
            $this->dashboardModel->refreshCache();
            
            $estatisticas = $this->dashboardModel->getEstatisticas();
            $mudancas = $this->dashboardModel->calcularMudancasReais();
            $pendentes = $this->dashboardModel->getCandidatosPendentes();

            return response()->json([
                'success' => true,
                'estatisticas' => $estatisticas,
                'mudancas' => $mudancas,
                'pendentes' => $pendentes,
                'timestamp' => now()->format('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error("Erro na API de estatísticas: " . $e->getMessage());
            
            return response()->json([
                'error' => 'Erro ao carregar estatísticas',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    public function aprovarCandidato(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'candidato_id' => 'required|exists:candidatos,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'ID do candidato inválido'], 400);
        }

        try {
            $candidato = Candidatos::find($request->candidato_id);
            $candidato->status = 'aprovado';
            $candidato->save();

            $this->registrarAuditoria('candidato_aprovado', $candidato->id, Auth::id());
            
            return response()->json(['success' => true, 'message' => 'Candidato aprovado com sucesso']);

        } catch (\Exception $e) {
            Log::error("Erro ao aprovar candidato: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao aprovar candidato'], 500);
        }
    }

    public function rejeitarCandidato(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'candidato_id' => 'required|exists:candidatos,id',
            'motivo' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Dados inválidos'], 400);
        }

        try {
            $candidato = Candidatos::find($request->candidato_id);
            $motivoFormatado = "\nRejeição em " . now()->format('d/m/Y H:i') . ": " . ($request->motivo ?? 'Sem motivo especificado');
            
            $candidato->status = 'rejeitado';
            $candidato->observacoes = $candidato->observacoes . $motivoFormatado;
            $candidato->save();

            $this->registrarAuditoria('candidato_rejeitado', $candidato->id, Auth::id(), $request->motivo);
            
            return response()->json(['success' => true, 'message' => 'Candidato rejeitado com sucesso']);

        } catch (\Exception $e) {
            Log::error("Erro ao rejeitar candidato: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao rejeitar candidato'], 500);
        }
    }

    public function adicionarCurso(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'designacao' => 'required|string|max:255',
            'faculdade_id' => 'nullable|exists:faculdades,id',
            'vagas' => 'nullable|integer|min:0',
            'duracao' => 'nullable|string|max:50',
            'descricao' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        return response()->json(['error' => 'Funcionalidade de cursos ainda não implementada'], 501);
    }

    public function atualizarUsuario(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'usuario_id' => 'required|exists:usuarios,id',
            'role_id' => 'required|exists:roles,id',
            'ativo' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Dados inválidos'], 400);
        }

        try {
            $usuario = usuarios::find($request->usuario_id);
            $usuario->role_id = $request->role_id;
            $usuario->ativo = $request->ativo;
            $usuario->save();

            $this->registrarAuditoria('usuario_atualizado', $usuario->id, Auth::id());
            
            return response()->json(['success' => true, 'message' => 'Usuário atualizado com sucesso']);

        } catch (\Exception $e) {
            Log::error("Erro ao atualizar usuário: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao atualizar usuário'], 500);
        }
    }

    private function registrarAuditoria(string $acao, $entidadeId, int $usuarioId, string $detalhes = ''): void
    {
       
        Log::info("Auditoria: {$acao} entidade={$entidadeId} usuario={$usuarioId} detalhes={$detalhes}");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}