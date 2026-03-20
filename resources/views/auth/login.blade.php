<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="container d-flex">
     <form action="{{ url('auth/login') }}" method="POST" class="m-auto bg-white p-5 rounded shadow-lg w-form"> 
    @csrf

    <h2 class="text-center">Login Form</h2>

    <div class="mb-3">
        <label for="usuarioInput">Usuario</label>
        <input name="usuario" type="text" class="form-control" id="usuarioInput"
            placeholder="Usuario">

        @error('usuario')
        <small class="text-danger mt-1">
            <strong>{{ $message }}</strong>
        </small>
        @enderror
    </div>

    <div class="mb-3">
        <label for="passwordInput">Contraseña</label>
        <input type="password" name="password" class="form-control" id="passwordInput"
            placeholder="Contraseña">

        @error('password')
        <small class="text-danger mt-1">
            <strong>{{ $message }}</strong>
        </small>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100">INGRESAR</button>
</form>
    </div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

    
</body>
</html>