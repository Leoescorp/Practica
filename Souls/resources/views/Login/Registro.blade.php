<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
    <h1>Registro</h1>

    @if($errors->any())
    @foreach($errors->all() as $e)
        <ul>
            <li>{{ $e }}</li>
        </ul>
    @endforeach
    @endif
    
    <form action="{{ route('registrado') }}" method="post">
        @csrf 
        <label for="Nombre">Nombre</label><input type="text" name="Nombre" value="{{ old('Nombre') }}" required><br>
        <label for="Apellido">Apellido</label><input type="text" name="Apellido" value="{{ old('Apellido') }}" required><br>
        <label for="ID_TD">TD</label>
        <select name="ID_TD">
            <option disabled selected>Seleccione un TD</option>
            @foreach($TD as $a)
            <option value="{{ $a->ID_TD }}" {{ old('ID_TD') == $a->ID_TD ? 'selected' : '' }}>{{ $a->Documento }}</option>
            @endforeach
        </select><br>
        <label for="N_Documento">N_Documento</label><input type="number" name="N_Documento" value="{{ old('N_Documento') }}" required><br>
        <label for="Correo">Correo</label><input type="email" name="Correo" value="{{ old('Correo') }}" required><br>
        <label for="Password">Contraseña</label><input type="password" name="Password" required><br>
        <label for="Password">Confirmar contraseña</label><input type="password" name="Password_confirmation" required><br>
        <button type="submit">registrarse</button>
        <button type="reset">Cancelar</button>
    </form>

    <a href="{{ route('login') }}"><button type="submit">login</button></a>
</body>
</html>