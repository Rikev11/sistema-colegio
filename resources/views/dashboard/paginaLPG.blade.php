<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaginaLPG</title>

    <link rel="stylesheet" href="{{ asset('css/estilobar.css') }}">
</head>
<body>

<aside class="sidebar">

    <ul class="sidebar_list">

        <li class="sidebar_element sidebar_element--logo">

            <img src="{{ asset('assets/logoLPG.png') }}" 
                 class="sidebar_icon sidebar_icon--logo"
                 alt="Logo LPG">

            <p class="sidebar_text">LEONCIO PRADO GUTIERREZ</p>

        </li>


  <li class="sidebar_element">

<a href="{{ route('perfil') }}" class="sidebar_link">

<svg xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     class="sidebar_icon">

<path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>

</svg>

<div class="sidebar_hide">
<p class="sidebar_text">Nombre</p>
</div>

</a>

</li>
  <li class="sidebar_element">

<a href="{{ route('cursos') }}" class="sidebar_link">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="24"
         height="24"
         viewBox="0 0 24 24"
         class="sidebar_icon">

        <path d="M4 3h14a2 2 0 012 2v14a1 1 0 01-1.447.894L14 17.618l-4.553 2.276A1 1 0 018 19V5a2 2 0 012-2z"/>

    </svg>

    <div class="sidebar_hide">
        <p class="sidebar_text">Cursos</p>
    </div>

</a>

</li>

<li class="sidebar_element">

<a href="{{ route('calendario') }}" class="sidebar_link">

<svg xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     class="sidebar_icon">

<path d="M7 2v2H5a2 2 0 00-2 2v2h18V6a2 2 0 00-2-2h-2V2h-2v2H9V2H7zm14 8H3v10a2 2 0 002 2h14a2 2 0 002-2V10z"/>

</svg>

<div class="sidebar_hide">
<p class="sidebar_text">Calendario</p>
</div>

</a>

</li>

<li class="sidebar_element">

<a href="{{ route('mensajes') }}" class="sidebar_link">

<svg xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     class="sidebar_icon">

<path d="M2 4a2 2 0 012-2h16a2 2 0 012 2v12a2 2 0 01-2 2H6l-4 4V4z"/>

</svg>

<div class="sidebar_hide">
<p class="sidebar_text">Mensajes</p>
</div>

</a>

</li>

<li class="sidebar_element">

<a href="{{ route('calificaciones') }}" class="sidebar_link">

<svg xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     class="sidebar_icon">

<path d="M3 3h2v18H3V3zm16 18H7V9h12v12z"/>

</svg>

<div class="sidebar_hide">
<p class="sidebar_text">Calificaciones</p>
</div>

</a>

</li>
    </ul>

</aside>

</body>
</html>