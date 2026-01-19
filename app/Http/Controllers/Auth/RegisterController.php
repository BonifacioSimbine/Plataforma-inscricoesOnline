<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome_completo' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:usuarios',
            'email' => 'required|string|email|max:150|unique:usuarios',
            'password' => 'required|string|min:8|confirmed',
            'user_role' => 'sometimes|string|in:admin,candidato,user'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = usuarios::create([
            'nome_completo' => $request->nome_completo,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_role' => $request->user_role ?? 'user',
        ]);

        Auth::login($user);

        return redirect('/dashboard')
            ->with('success', 'Conta criada com sucesso!');
    }
}
