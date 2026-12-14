<?php
/**
 * bd.php - Funciones de acceso a la base de datos TRAGAPERRAS.
 * Se facilita la función conectar(). El alumno añadirá validarUsuario(),
 * guardarPartida() y obtenerEstadisticas().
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

/**
 * Comprueba si existen un usuario y una clave en la tabla jugadores.
 * 
 * @return array|null Fila del jugador (login, nombre) o null si no es válido.
 */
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

/**
 * Actualiza partidas (+1), tiradas y balance del jugador en la base de datos.
 */
function guardarPartida(mysqli $con, string $login, int $tiradas, int $balance): bool
{
    $stmt = mysqli_prepare(
        $con,
        'UPDATE jugadores SET partidas = partidas + 1, tiradas = tiradas + ?, balance = balance + ? WHERE login = ?'
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'iis', $tiradas, $balance, $login);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

/**
 * Devuelve todos los jugadores ordenados por balance de mayor a menor.
 *
 * @return array Lista de filas asociativas con login, nombre, partidas, tiradas y balance.
 */
function obtenerEstadisticas(mysqli $con): array
{
    $sql = 'SELECT login, nombre, partidas, tiradas, balance FROM jugadores ORDER BY balance DESC, nombre ASC';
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
