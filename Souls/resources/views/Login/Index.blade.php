<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <h1>Administrador</h1>
    @if(session('Bienvenido'))
        <h2>{{ session('Bienvenido') }}</h2>
    @endif

    @if(session('Mensaje'))
        <h2>{{ session('Mensaje') }}</h2>
    @endif
    <table border="5">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>TD</th>
                <th>Documento</th>
                <th>Rol</th>
                <th>Correo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($Usuarios as $u)
            <tr>
                <td>{{ $u->Nombre }}</td>
                <td>{{ $u->Apellido }}</td>
                <td>{{ $u->TD->Documento }}</td>
                <td>{{ $u->N_Documento }}</td>
                <td>{{ $u->ROL->Rol }}</td>
                <td>{{ $u->Correo }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('Perfil_Index') }}"><button type="submit">Perfil</button></a>
</body>
</html>