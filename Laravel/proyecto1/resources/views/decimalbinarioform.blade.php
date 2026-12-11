<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Binario</title>
</head>
<body>
    <h1>Pasar Decimal a Binario</h1>
    <form action="{{ route('binario') }}" method="POST">
        @csrf

        <label for="num">Número a convertir:</label>
        <input type="text" id="num" name="num" required><br><br>

        <button type="submit">Calcular</button>
    </form>
</body>
</html>