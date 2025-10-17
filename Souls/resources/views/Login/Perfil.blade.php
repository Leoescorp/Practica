<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Perfil</h1>

    @if(session('Bienvenido'))
        <h2>{{ session('Bienvenido') }}</h2>
    @endif

    <p>Nombre: {{ $User->Nombre }}</p>
    <p>Apellido: {{ $User->Apellido }}</p>
    <p>TD: {{ $User->TD->Documento }}</p>
    <p>Documento: {{ $User->N_Documento }}</p>
    <p>Rol: {{ $User->ROL->Rol }}</p>
    <p>Correo: {{ $User->Correo }}</p>

    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Cerrar Sesion</button>
    </form>
</body>
</html>