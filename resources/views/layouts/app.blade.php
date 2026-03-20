<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title')</title>

<link rel="stylesheet" href="{{ asset('css/estilobar.css') }}">

@stack('styles')

</head>
<body>

<div class="dashboard">

@include('layouts.sidebar')

<main class="main_content">

@yield('content')

</main>

</div>


@stack('scripts')

</body>
</html>