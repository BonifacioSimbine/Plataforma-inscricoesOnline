<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\usuarios;
use App\Models\Inscricao;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login', [
            'title' => 'Login na Plataforma'
        ]);
    }

    public function login(Request $request)
    {
      
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4'
        ]);

        $credentials = $request->only('email', 'password');

        // Verificar se o usuário existe e está ativo
        $user = usuarios::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'E-mail não encontrado.',
            ])->withInput();
        }

        if (!$user->ativo) {
            return back()->withErrors([
                'email' => 'Esta conta está desativada.',
            ])->withInput();
        }

      
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

         
            return $this->redirectAfterLogin(Auth::user());
        }

        return back()->withErrors([
            'password' => 'Senha incorreta.',
        ])->withInput();
    }

    private function redirectAfterLogin($user)
    {
        if ($user->user_role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

      
        $inscricao = Inscricao::findByUserId($user->id);

        if ($inscricao && $inscricao->isCompleta()) {
            return redirect()->intended('/dashboard');
        }

       
        return redirect()->intended('/user/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}