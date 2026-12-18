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
        'SELECT id_jugador, login, apodo FROM jugadores WHERE login = ? AND clave = ? LIMIT 1'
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
 * Registra una partida finalizada en la tabla partidas.
 *
 * @return bool True si se insertó correctamente, false en caso contrario.
 */
function registrarPartida(mysqli $con, int $numCasillas, int $intentosUsados, int $encontrada, int $idJugador): bool
{
    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO partidas (num_casillas, intentos_usados, encontrada, id_jugador)
         VALUES (?, ?, ?, ?)'
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'iiii', $numCasillas, $intentosUsados, $encontrada, $idJugador);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

/**
 * Devuelve el ranking global de jugadores incluyendo aquellos sin partidas.
 *
 * @return array<int, array<string, mixed>>
 */
function obtenerRanking(mysqli $con): array
{
    $sql = 'SELECT j.id_jugador,
                   j.login,
                   j.apodo,
                   COUNT(p.id_partida) AS total_partidas,
                   SUM(p.encontrada) AS total_ganadas,
                   AVG(p.intentos_usados) AS media_intentos
            FROM jugadores j
            LEFT JOIN partidas p ON p.id_jugador = j.id_jugador
            GROUP BY j.id_jugador, j.login, j.apodo
            ORDER BY total_ganadas DESC, media_intentos ASC, j.login ASC';

    $resultado = mysqli_query($con, $sql);
    if (!$resultado) {
        return [];
    }

    $filas = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $fila['total_partidas'] = (int) ($fila['total_partidas'] ?? 0);
        $fila['total_ganadas']  = (int) ($fila['total_ganadas'] ?? 0);
        $fila['media_intentos'] = ($fila['media_intentos'] !== null)
            ? (float) $fila['media_intentos']
            : 0.0;
        $filas[] = $fila;
    }

    mysqli_free_result($resultado);
    return $filas;
}
?>