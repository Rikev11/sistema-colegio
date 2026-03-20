<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        return view('dashboard.perfil');
    }

    public function update(Request $request)
    {
       $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'nullable|confirmed|min:8',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;


        $user->telefono = $request->telefono;
        $user->direccion = $request->direccion;


        if ($request->password) {

            if (!Hash::check($request->password_actual, $user->password)) {
                return back()->withErrors([
                    'password_actual' => 'La contraseña actual es incorrecta'
                ]);
            }

            $user->password = bcrypt($request->password);
        }

        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente');
    }
}