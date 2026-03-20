@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/calificaciones.css') }}">
@endpush

@section('title','Calificaciones')

@section('content')

<div class="card-container">

@foreach($cursos as $curso)
    <div class="card">
        <div class="card-content">

            <h3>{{ strtoupper($curso['nombre']) }}</h3>

            <p><strong>Profesor:</strong> {{ $curso['profesor'] }}</p>

            <a href="{{ route('calificaciones.curso', $curso['nombre']) }}" class="btn">
                Revisar califaciones
            </a>

        </div>
    </div>
@endforeach

</div>

@endsection