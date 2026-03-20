<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursoController extends Controller
{
 public function index()
    {
        return view('dashboard.cursos');
    }

    public function show($nombre)
{
    $nombre = ucfirst($nombre); 
    return view('dashboard.contenidocursos', compact('nombre'));
}
}
