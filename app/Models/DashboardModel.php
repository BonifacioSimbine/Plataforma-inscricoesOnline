<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DashboardModel extends Model
{
    public function getCandidatoData(int $userId): ?array
    {
        try {
            return DB::table('candidatos as c')
                ->select(
                    'c.*',
                    'p1.designacao as provincia_nascimento',
                    'p2.designacao as provincia_residencia',
                    'p3.designacao as provincia_candidatura',
                    'e.designacao as escola_secundaria',
                    'd.designacao as delegacao',
                    'r.designacao as regime_ensino',
                    'curso1.designacao as curso_opcao1',
                    'curso2.designacao as curso_opcao2',
                    'c.created_at'
                )
                ->leftJoin('provincia as p1', 'c.provNasc', '=', 'p1.id')
                ->leftJoin('provincia as p2', 'c.provResi', '=', 'p2.id')
                ->leftJoin('provincia as p3', 'c.provCandi', '=', 'p3.id')
                ->leftJoin('escola_pre as e', 'c.escolaPu', '=', 'e.id')
                ->leftJoin('delegacao as d', 'c.deleg', '=', 'd.id')
                ->leftJoin('regime as r', 'c.regime', '=', 'r.id')
                ->leftJoin('cursos as curso1', 'c.opcao1', '=', 'curso1.id')
                ->leftJoin('cursos as curso2', 'c.opcao2', '=', 'curso2.id')
                ->where('c.usuario_id', $userId)
                ->first()
                ?->toArray();
        } catch (\Exception $e) {
            Log::error("Erro ao buscar dados do candidato: " . $e->getMessage());
            return null;
        }
    }

    public function getStatusPagamento(int $userId): array
    {
        try {
            $result = DB::table('pagamentos')
                ->select('status', DB::raw('COUNT(*) as total'))
                ->where('user_id', $userId)
                ->groupBy('status')
                ->get();

            $status = [
                'total' => 0,
                'aprovados' => 0,
                'pendentes' => 0,
                'rejeitados' => 0
            ];

            foreach ($result as $row) {
                $status['total'] += $row->total;
                if ($row->status === 'aprovado') {
                    $status['aprovados'] = $row->total;
                } elseif ($row->status === 'pendente') {
                    $status['pendentes'] = $row->total;
                } elseif ($row->status === 'rejeitado') {
                    $status['rejeitados'] = $row->total;
                }
            }

            return $status;
        } catch (\Exception $e) {
            Log::error("Erro ao buscar status de pagamento: " . $e->getMessage());
            return $this->getStatusPadrao();
        }
    }

    public function getDocumentosStatus(int $userId): array
    {
        try {
            $result = DB::table('documentos')
                ->select('status', DB::raw('COUNT(*) as total'))
                ->where('user_id', $userId)
                ->groupBy('status')
                ->get();

            $status = [
                'total' => 0,
                'aprovados' => 0,
                'pendentes' => 0,
                'rejeitados' => 0
            ];

            foreach ($result as $row) {
                $status['total'] += $row->total;
                if ($row->status === 'aprovado') {
                    $status['aprovados'] = $row->total;
                } elseif ($row->status === 'pendente') {
                    $status['pendentes'] = $row->total;
                } elseif ($row->status === 'rejeitado') {
                    $status['rejeitados'] = $row->total;
                }
            }

            return $status;
        } catch (\Exception $e) {
            Log::error("Erro ao buscar status de documentos: " . $e->getMessage());
            return $this->getStatusPadrao();
        }
    }

    public function getProximosEventos(): array
    {
        try {
            return DB::table('eventos')
                ->select('titulo', 'descricao', 'tipo', 'data_evento', 'local_evento', 'importante')
                ->where('data_evento', '>=', now())
                ->where('ativo', true)
                ->orderBy('data_evento', 'asc')
                ->limit(5)
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error("Erro ao buscar próximos eventos: " . $e->getMessage());
            return [];
        }
    }

    public function getNotificacoes(int $userId): array
    {
        try {
            return DB::table('notificacoes')
                ->select('titulo', 'mensagem', 'tipo', 'created_at', 'lida')
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error("Erro ao buscar notificações: " . $e->getMessage());
            return [];
        }
    }

    public function calcularProgressoCandidatura(int $userId): int
    {
        $etapas = [
            'inscricao' => false,
            'documentos' => false,
            'pagamento' => false
        ];

        // Verifica se tem inscrição
        $inscricao = $this->getCandidatoData($userId);
        $etapas['inscricao'] = !empty($inscricao);

        // Verifica documentos
        $documentos = $this->getDocumentosStatus($userId);
        $etapas['documentos'] = $documentos['total'] >= 2;

        // Verifica pagamento
        $pagamentos = $this->getStatusPagamento($userId);
        $etapas['pagamento'] = $pagamentos['aprovados'] > 0;

        // Calcula progresso
        $progresso = 0;
        if ($etapas['inscricao']) $progresso += 33;
        if ($etapas['documentos']) $progresso += 33;
        if ($etapas['pagamento']) $progresso += 34;

        return min($progresso, 100);
    }

    public function getCalendarioProvas(int $userId): array
    {
        try {
            return DB::table('provas as p')
                ->select(
                    'p.data_prova',
                    'p.hora_inicio',
                    'p.hora_fim',
                    'p.local_prova',
                    'c.designacao as curso',
                    'p.sala'
                )
                ->join('candidatos as cand', 'cand.id', '=', 'p.candidato_id')
                ->join('cursos as c', 'cand.opcao1', '=', 'c.id')
                ->where('cand.usuario_id', $userId)
                ->orderBy('p.data_prova', 'asc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error("Erro ao buscar calendário de provas: " . $e->getMessage());
            return [];
        }
    }

    private function getStatusPadrao(): array
    {
        return [
            'total' => 0,
            'aprovados' => 0,
            'pendentes' => 0,
            'rejeitados' => 0
        ];
    }
}