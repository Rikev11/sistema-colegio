<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }

    public function loginVerify(Request $request)
    {
        $credentials = $request->validate([
            'usuario' => 'required',
            'password' => 'required|min:8'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/dashboard/paginaLPG');
        }

        return back()->withErrors([
            'usuario' => 'Credenciales incorrectas'
        ]);
    }

}