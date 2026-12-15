<?php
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
 * Comprueba si existen un usuario y una clave en la tabla usuarios.
 * 
 * @return array|null Fila del usuario (login, nombre) o null si no es válido.
 */
function validarUsuario(mysqli $con, string $login, string $clave): ?array{
    $stmt = mysqli_prepare(
        $con,
        'SELECT login, nombre FROM usuarios WHERE login = ? AND clave = ? LIMIT 1'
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

function obtenerRetoAleatorio(mysqli $con): ?array
{
    $sql = 'SELECT id, enunciado, solucion, imagenes FROM retos ORDER BY RAND() LIMIT 1';
    $resultado = mysqli_query($con, $sql);
    if (!$resultado) {
        return null;
    }
    $reto = mysqli_fetch_assoc($resultado);
    mysqli_free_result($resultado);

    return $reto ?: null;
}

function registrarResultado(mysqli $con, string $login, int $deltaPuntos, int $intentos): bool
{
    $stmt = mysqli_prepare(
        $con,
        'UPDATE usuarios SET puntos = puntos + ?, intentos_totales = intentos_totales + ? WHERE login = ?'
    );

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'iis', $deltaPuntos, $intentos, $login);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

function obtenerClasificacion(mysqli $con): array
{
    $sql = 'SELECT login, nombre, puntos, intentos_totales FROM usuarios ORDER BY puntos DESC, nombre ASC';
    $resultado = mysqli_query($con, $sql);
    if(!$resultado){
        return [];
    }

    $filas = [];
    while ($fila = mysqli_fetch_assoc($resultado)){
        $filas[] = $fila;
    }

    mysqli_free_result($resultado);
    return $filas;
}