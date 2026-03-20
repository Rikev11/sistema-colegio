@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/cursos.css') }}">
@endpush

@section('title','Cursos')

@section('content')

@php
$cursos = [
    ['nombre' => 'matematica', 'img' => 'matematica.png'],
    ['nombre' => 'historia', 'img' => 'historia.png'],
    ['nombre' => 'ciencias', 'img' => 'cienciasnaturales.png'],
    ['nombre' => 'religion', 'img' => 'religion.png'],
    ['nombre' => 'educacionfisica', 'img' => 'educacionfisica.png'],
    ['nombre' => 'comunicacion', 'img' => 'comunicacion.png'],
];
@endphp

<div class="card-container">

@foreach($cursos as $curso)
<div class="card">
    
    <img src="{{ asset('assets/' . $curso['img']) }}">

    <div class="card-content">
        <h3>{{ strtoupper($curso['nombre']) }}</h3>

        <p>Profesor:</p>
        <p>DIA : HORA:</p>

        <a href="{{ route('curso.ver', $curso['nombre']) }}" class="btn">
            INGRESAR
        </a>
    </div>

</div>
@endforeach

</div>

@endsection