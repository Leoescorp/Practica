<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje</title>
</head>
<body>
    <h1>Mensajes</h1>
    @if(session('Mensaje'))
        <h2>{{ session('Mensaje') }}</h2>
    @endif

<a href="{{ route('login') }}"><button type="submit">login</button></a>
</body>
</html>