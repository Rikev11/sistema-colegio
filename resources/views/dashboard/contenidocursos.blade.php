@extends('layouts.app')

@push('styles') 
<link rel="stylesheet" href="{{ asset('css/contenidocursos.css') }}">
@endpush

@section('title','Contenido del Curso')

@section('content')

@php
$semanas = [1,2,3,4,5];
@endphp

<ul class="list">

@foreach($semanas as $semana)
<li>
    <a href="#" class="nav_link">SEMANA {{ $semana }}</a>

    <ul class="list_show">
        <li class="list_inside">
            <a href="#" class="nav_link--inside">MATERIAL</a>
        </li>

        <li class="list_inside">
            <a href="#" class="nav_link--inside">ACTIVIDADES</a>
        </li>
    </ul>
</li>
@endforeach

</ul>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.nav_link').forEach(link => {
    link.addEventListener('click', e => {
        e.preventDefault();
        const submenu = link.nextElementSibling;
        submenu.classList.toggle('active');
    });
});
</script>
@endpush