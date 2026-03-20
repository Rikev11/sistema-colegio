@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/mensajes.css') }}">
@endpush

@section('title','Mensajes')

@section('content')

<div class="card-container">

@foreach($cursos as $curso)
    <div class="card">
        <div class="card-content">

            <h3>{{ strtoupper($curso['nombre']) }}</h3>

            <p><strong>Profesor:</strong> {{ $curso['profesor'] }}</p>

            <p><strong>Horario:</strong> {{ $curso['horario'] ?? 'No definido' }}</p>

            <a href="{{ route('mensajes.curso', $curso['nombre']) }}" class="btn">
                Revisar mensajes
            </a>

        </div>
    </div>
@endforeach

</div>

@endsection