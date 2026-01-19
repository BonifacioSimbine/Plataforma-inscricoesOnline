<?php

namespace App\Http\Controllers;

use App\Models\Inscricao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CandidatoController extends Controller
{
    public function showDashboard()
    {
        $user = Auth::user();
        
        
        if (!$user || ($user->user_role ?? null) !== 'user') {
            Session::flash('error', 'Acesso negado. Faça login como candidato.');
            return redirect('/login');
        }

       
        $dadosInscricao = Inscricao::findByUserId($user->id);

        if ($dadosInscricao) {
            return view('dashboard.candidato_completo', [
                'usuario_nome'       => $user->nome,
                'inscricao_completa' => true,
                'dados_inscricao'    => $dadosInscricao,
            ]);
        }

        // Sem inscrição completa: usar o dashboard simples de user
        return redirect()->route('dashboard.dashboard');
    }
    
    public function showInscricaoForm()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect('/login');
            }

           
            $formData = Inscricao::getFormData(); 

            return view('inscricao.form', [
                'inscricao' => $formData,
                'data' => $formData
            ]);
            
        } catch (\Exception $e) {
            Log::error("Erro ao carregar formulário de inscrição: " . $e->getMessage());
            Session::flash('error', 'Erro ao carregar formulário.');
            return redirect('/candidato/dashboard');
        }
    }

    public function showInscricaoUpdateForm()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect('/login');
            }

           
            $dadosCandidato = Inscricao::where('usuario_id', $user->id)->first();
            
            if (!$dadosCandidato) {
                Session::flash('error', 'Nenhuma inscrição encontrada para atualizar.');
                return redirect('/candidato/dashboard');
            }

           
            $formData = Inscricao::getFormData();

            return view('inscricao.actualizar', [
                'dados_candidato' => $dadosCandidato,
                'inscricao' => $formData
            ]);
            
        } catch (\Exception $e) {
            Log::error("Erro ao carregar formulário de atualização: " . $e->getMessage());
            Session::flash('error', 'Erro ao carregar formulário de atualização.');
            return redirect('/candidato/dashboard');
        }
    }

    public function processInscricao(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $validator = Validator::make($request->all(), [
            'nome' => ['required', 'string', 'min:3'],
            'apelido' => ['required', 'string'],
            'tipoDocument' => ['required', 'string'],
            'documentID' => ['required', 'string'],
            'dataNasc' => ['required', 'date'],
            'sexo' => ['required', 'string'],
            'estdCivil' => ['required', 'string'],
            'nacionalidade' => ['required', 'string'],
            'provNasc' => ['required', 'string'],
            'provResi' => ['required', 'string'],
            'provCandi' => ['required', 'string'],
            'escolaPu' => ['required', 'string'],
            'secao' => ['required', 'string'],
            'regime' => ['required', 'string'],
            'opcao1' => ['required', 'string'],
            'deleg' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect('/candidato/inscricao')
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'usuario_id' => $user->id,
            'nome' => $request->nome,
            'apelido' => $request->apelido,
            'tipoDocument' => $request->tipoDocument,
            'documentID' => $request->documentID,
            'dataNasc' => $request->dataNasc,
            'sexo' => $request->sexo,
            'estdCivil' => $request->estdCivil,
            'nacionalidade' => $request->nacionalidade,
            'provNasc' => $request->provNasc,
            'provResi' => $request->provResi,
            'provCandi' => $request->provCandi,
            'escolaPu' => $request->escolaPu,
            'secao' => $request->secao,
            'regime' => $request->regime,
            'opcao1' => $request->opcao1,
            'opcao2' => $request->opcao2,
            'deleg' => $request->deleg,
        ];

        try {
            $inscricao = Inscricao::create($data);

            if ($inscricao) {
                Session::flash('success', 'Inscrição concluída com sucesso!');
                return redirect('/candidato/dashboard');
            } else {
                Session::flash('error', 'Não foi possível completar a inscrição.');
                return redirect('/inscricao')->withInput();
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'Duplicate entry') !== false) {
                Session::flash('error', 'Este número de documento já está registrado no sistema. ' . 
                              'Se você já tem uma inscrição, faça login com suas credenciais.');
            } else {
                Session::flash('error', 'Ocorreu um erro ao salvar a inscrição. Por favor, tente novamente.');
                Log::error("Erro ao salvar inscrição: " . $e->getMessage());
            }
            
            return redirect('/inscricao')->withInput();
        }
    }

    public function processActualizarInscricao(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $validator = Validator::make($request->all(), [
            'nome' => ['required', 'string', 'min:3'],
            'apelido' => ['required', 'string'],
            'tipoDocument' => ['required', 'string'],
            'documentID' => ['required', 'string'],
            'dataNasc' => ['required', 'date'],
            'sexo' => ['required', 'string'],
            'estdCivil' => ['required', 'string'],
            'nacionalidade' => ['required', 'string'],
            'provNasc' => ['required', 'string'],
            'provResi' => ['required', 'string'],
            'provCandi' => ['required', 'string'],
            'escolaPu' => ['required', 'string'],
            'secao' => ['required', 'string'],
            'regime' => ['required', 'string'],
            'opcao1' => ['required', 'string'],
            'deleg' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect('/inscricao/actualizar')
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'nome' => $request->nome,
            'apelido' => $request->apelido,
            'tipoDocument' => $request->tipoDocument,
            'documentID' => $request->documentID,
            'dataNasc' => $request->dataNasc,
            'sexo' => $request->sexo,
            'estdCivil' => $request->estdCivil,
            'nacionalidade' => $request->nacionalidade,
            'provNasc' => $request->provNasc,
            'provResi' => $request->provResi,
            'provCandi' => $request->provCandi,
            'escolaPu' => $request->escolaPu,
            'secao' => $request->secao,
            'regime' => $request->regime,
            'opcao1' => $request->opcao1,
            'opcao2' => $request->opcao2,
            'deleg' => $request->deleg,
        ];

        try {
            $actualizado = Inscricao::where('usuario_id', $user->id)->update($data);

            if ($actualizado) {
                Session::flash('success', 'Dados atualizados com sucesso!');
            } else {
                Session::flash('error', 'Não foi possível atualizar os dados.');
            }
            
            return redirect('/inscricao/actualizar');

        } catch (\Exception $e) {
            Session::flash('error', 'Ocorreu um erro ao atualizar os dados. Por favor, tente novamente.');
            Log::error("Erro ao atualizar inscrição: " . $e->getMessage());
            
            return redirect('/inscricao/actualizar')->withInput();
        }
    }
   
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}