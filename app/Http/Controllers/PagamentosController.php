<?php

namespace App\Http\Controllers;

use App\Models\Pagamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PagamentosController extends Controller
{
    public function showPagamentos()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        try {
            $pagamentos = Pagamento::where('user_id', $user->id)->get();
            $taxaCandidatura = 2500; 

            return view('pagamentos.list', [
                'pagamentos' => $pagamentos,
                'taxaCandidatura' => $taxaCandidatura
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar pagamentos: " . $e->getMessage());
            Session::flash('error', 'Erro ao carregar página de pagamentos.');
            return redirect('/candidato/dashboard');
        }
    }

    public function processarPagamento(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        Log::info("=== PROCESSANDO PAGAMENTO ===");
        Log::info("User ID: " . $user->id);
        Log::info("Files: " . print_r($request->file(), true));
        Log::info("Post: " . print_r($request->all(), true));

        $validator = Validator::make($request->all(), [
            'metodo' => ['required', 'in:numerario,transferencia'],
            'valor' => ['required', 'numeric'],
            'comprovativo' => ['required_if:metodo,transferencia', 'file', 'max:2048', 'mimes:pdf,jpg,jpeg,png'] 
        ]);

        if ($validator->fails()) {
            return redirect('/candidato/pagamentos')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $referencia = $this->gerarReferencia($user->id);
            
            $dadosPagamento = [
                'user_id' => $user->id,
                'referencia' => $referencia,
                'valor' => $request->valor,
                'metodo' => $request->metodo,
                'status' => 'pendente',
                'comprovativo_path' => null
            ];

        
            if ($request->metodo === 'transferencia' && $request->hasFile('comprovativo')) {
                $file = $request->file('comprovativo');
                $filename = 'comprovativo_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('comprovativos', $filename, 'public');
                $dadosPagamento['comprovativo_path'] = $path;
            }

            Pagamento::create($dadosPagamento);

            Session::flash('success', 'Pagamento registrado com sucesso! Referência: ' . $referencia);

        } catch (\Exception $e) {
            Log::error("Erro no pagamento: " . $e->getMessage());
            Session::flash('error', 'Erro ao registrar pagamento: ' . $e->getMessage());
        }

        return redirect('/candidato/pagamentos');
    }

    public function downloadComprovativo($pagamentoId)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        try {
            $pagamento = Pagamento::where('id', $pagamentoId)
                ->where('user_id', $user->id)
                ->first();

            if (!$pagamento || empty($pagamento->comprovativo_path)) {
                Session::flash('error', 'Comprovativo não encontrado.');
                return redirect('/candidato/pagamentos');
            }

            if (!Storage::disk('public')->exists($pagamento->comprovativo_path)) {
                Session::flash('error', 'Arquivo não encontrado.');
                return redirect('/candidato/pagamentos');
            }

            $filename = 'comprovativo_' . $pagamentoId . '.' . pathinfo($pagamento->comprovativo_path, PATHINFO_EXTENSION);
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk('public');

            return $disk->download($pagamento->comprovativo_path, $filename);

        } catch (\Exception $e) {
            Log::error("Erro ao baixar comprovativo: " . $e->getMessage());
            Session::flash('error', 'Erro ao baixar comprovativo.');
            return redirect('/candidato/pagamentos');
        }
    }

    private function gerarReferencia($userId): string
    {
        return 'REF_' . $userId . '_' . time() . '_' . rand(1000, 9999);
    }
}