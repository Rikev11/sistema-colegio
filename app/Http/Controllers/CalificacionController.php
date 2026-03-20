<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalificacionController extends Controller
{
       public function index()
{
    $cursos = [
        ['nombre' => 'Matemática', 'profesor' => 'Juan Pérez'],
        ['nombre' => 'Historia', 'profesor' => 'Ana López'],
        ['nombre' => 'Ciencias Naturales', 'profesor' => 'Luis Díaz'],
        ['nombre' => 'Religión', 'profesor' => 'María Torres'],
        ['nombre' => 'Educación Física', 'profesor' => 'Carlos Ruiz'],
        ['nombre' => 'Comunicación', 'profesor' => 'Elena Vargas'],
    ];

    return view('dashboard.calificaciones', compact('cursos'));
}

}
