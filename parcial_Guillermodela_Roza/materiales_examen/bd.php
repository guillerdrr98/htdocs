<?php
/**
 * bd.php - Funciones de acceso a la base de datos PIEDRAPAPEL.
 * Se facilita la función conectar(). El alumno añadirá guardarPartida()
 * (ejercicio 3) y las funciones que necesite.
 */
require_once 'config.php';

/**
 * Abre una conexión con la base de datos usando las constantes de config.php.
 *
 * @return mysqli Conexión abierta con juego de caracteres utf8mb4.
 */
function conectar(): mysqli
{
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$con) {
        die('Error de conexión: ' . mysqli_connect_error());
    }
    mysqli_set_charset($con, 'utf8mb4');
    return $con;
}

function validarUsuario(mysqli $con, string $login, string $clave): ?array{
    $stmt = mysqli_prepare(
        $con,
        'SELECT login, nombre FROM jugadores WHERE login = ? AND clave = ? LIMIT 1'
    );

    if(!$stmt){
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'ss', $login, $clave);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = $resultado ? mysqli_fetch_assoc($resultado) : null;
    mysqli_stmt_close($stmt);

    return $usuario ?: null;
}

function obtenerEstadisticas(mysqli $con): array
{
    $sql = 'SELECT login, nombre, partidas, ganadas, empatadas, perdidas, puntos FROM jugadores ORDER BY puntos DESC, nombre ASC';
    $resultado = mysqli_query($con, $sql);

    if (!$resultado) {
        return [];
    }

    $jugadores = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $jugadores[] = $fila;
    }

    mysqli_free_result($resultado);

    return $jugadores;
}
?>
