<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ConfiguracoesController extends Controller
{
    public function showConfiguracoes()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        try {
            return view('configuracoes.perfil', [
                'userData' => $user
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar configurações: " . $e->getMessage());
            Session::flash('error', 'Erro ao carregar configurações.');
            return redirect('/candidato/dashboard');
        }
    }

    public function actualizarConfiguracoes(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

       
        $acao = $request->input('acao', 'perfil');

        switch ($acao) {
            case 'perfil':
                return $this->actualizarPerfil($request, $user);
            case 'senha':
                return $this->actualizarSenha($request, $user);
            case 'notificacoes':
                return $this->actualizarNotificacoes($request, $user);
            default:
                Session::flash('error', 'Ação inválida.');
                return redirect('/candidato/configuracoes');
        }
    }

    private function actualizarPerfil(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'nome' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email', 'unique:usuarios,email,' . $user->id]
        ]);

        if ($validator->fails()) {
            return redirect('/candidato/configuracoes')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user->update([
                'nome_completo' => $request->nome,
                'email' => $request->email
            ]);

            Session::flash('success', 'Perfil atualizado com sucesso!');

        } catch (\Exception $e) {
            Log::error("Erro ao atualizar perfil: " . $e->getMessage());
            Session::flash('error', 'Erro ao atualizar perfil.');
        }

        return redirect('/candidato/configuracoes');
    }

    private function actualizarSenha(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'senha_atual' => ['required'],
            'nova_senha' => ['required', 'min:6'],
            'confirmar_senha' => ['required', 'same:nova_senha']
        ]);

        if ($validator->fails()) {
            return redirect('/candidato/configuracoes')
                ->withErrors($validator)
                ->withInput();
        }

        try {
          
            if (!Hash::check($request->senha_atual, $user->password)) {
                Session::flash('error', 'Senha atual incorreta.');
                return redirect('/candidato/configuracoes');
            }

          
            $user->update([
                'password' => Hash::make($request->nova_senha)
            ]);

            Session::flash('success', 'Senha alterada com sucesso!');

        } catch (\Exception $e) {
            Log::error("Erro ao alterar senha: " . $e->getMessage());
            Session::flash('error', 'Erro ao alterar senha.');
        }

        return redirect('/candidato/configuracoes');
    }

    private function actualizarNotificacoes(Request $request, User $user)
    {
      
        $preferencias = [
            'email_resultados' => $request->has('email_resultados'),
            'email_prazos' => $request->has('email_prazos'),
            'email_geral' => $request->has('email_geral'),
            'notificacao_site' => $request->has('notificacao_site')
        ];

       

        Session::flash('success', 'Preferências de notificação atualizadas!');
        return redirect('/candidato/configuracoes');
    }
}