@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
@endpush

@section('title','Perfil')

@section('content')

<div class="perfil-wrapper">

<div class="perfil-card">

<div class="perfil-header">

<img src="{{ asset('assets/default-user.png') }}" class="perfil-avatar">

<div>
<h2>{{ auth()->user()->name }}</h2>
<p class="perfil-role">{{ auth()->user()->rol ?? 'Usuario' }}</p>
</div>

</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<h4>Información personal</h4>

<div class="perfil-grid">

<div class="form-group">
<label>Nombre completo</label>
<input type="text" name="name" class="form-control"
value="{{ old('name', auth()->user()->name) }}">
@error('name')
    <small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Correo</label>
<input type="email" name="email" class="form-control"
value="{{ old('email', auth()->user()->email) }}">
@error('email')
    <small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Teléfono</label>
<input type="text" name="telefono" class="form-control"
value="{{ old('telefono', auth()->user()->telefono) }}">
@error('telefono')
    <small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Dirección</label>
<input type="text" name="direccion" class="form-control"
value="{{ old('direccion', auth()->user()->direccion) }}">
@error('direccion')
    <small style="color:red">{{ $message }}</small>
@enderror
</div>

</div>

<hr>

<h4>Cambiar contraseña</h4>

<div class="perfil-grid">

<div class="form-group">
<label>Contraseña actual</label>
<input type="password" name="password_actual" class="form-control">
@error('password_actual')
    <small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Nueva contraseña</label>
<input type="password" name="password" class="form-control">
@error('password')
    <small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Confirmar contraseña</label>
<input type="password" name="password_confirmation" class="form-control">
</div>

</div>

<button class="btn-guardar">
Guardar cambios
</button>

</form>

</div>

</div>

@endsection