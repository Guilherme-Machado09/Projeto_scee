<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
    
        $usuario = Usuario::where('login', $request->login)->first();

    
        if ($usuario && $usuario->senha === $request->senha) {
            Auth::login($usuario);
            return redirect()->route('equipamentos.index');
        }

        return back()->withErrors(['login' => 'Acesso Negado']);
    }

    // Faz o logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}