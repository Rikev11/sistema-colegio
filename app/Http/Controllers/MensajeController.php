<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MensajeController extends Controller
{
   public function index()
{
    $cursos = [
        ['nombre' => 'Matemática', 'profesor' => 'Juan Pérez', 'horario' => 'Lunes 8:00'],
        ['nombre' => 'Historia', 'profesor' => 'Ana López', 'horario' => 'Martes 10:00'],
        ['nombre' => 'Ciencias Naturales', 'profesor' => 'Luis Díaz', 'horario' => 'Miércoles 9:00'],
        ['nombre' => 'Religión', 'profesor' => 'María Torres', 'horario' => 'Jueves 11:00'],
        ['nombre' => 'Educación Física', 'profesor' => 'Carlos Ruiz', 'horario' => 'Viernes 7:00'],
        ['nombre' => 'Comunicación', 'profesor' => 'Elena Vargas', 'horario' => 'Lunes 12:00'],
    ];

    return view('dashboard.mensajes', compact('cursos'));
}

public function show($curso)
{
    return view('dashboard.chat', compact('curso'));
}
}
