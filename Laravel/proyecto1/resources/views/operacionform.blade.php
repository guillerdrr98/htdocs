<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Operaciones</title>
</head>
<body>
    <h1>Operaciones</h1>
    <form action="{{ route('resultado') }}" method="POST">
        @csrf

        <label for="num1">Número 1:</label>
        <input type="text" id="num1" name="num1" required><br><br>

        <label for="num2">Número 2:</label>
        <input type="text" id="num2" name="num2" required><br><br>

        <label for="operador">Operador:</label>
        <input type="text" id="operador" name="operador" required><br><br>

        <button type="submit">Calcular</button>
    </form>
</body>
</html>