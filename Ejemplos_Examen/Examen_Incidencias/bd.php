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
 * @return array|null Fila del tecnico (cod_tecnico, login) o null si no es válido.
 */
function validarUsuario(mysqli $con, string $login, string $clave): ?array{
    $stmt = mysqli_prepare(
        $con,
        'SELECT cod_tecnico, login FROM tecnicos WHERE login = ? AND clave = ? LIMIT 1'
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

function insertarIncidencia(mysqli $con, string $aula, string $equipo, int $urgencia, int $codTecnico): bool
{
    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO incidencias (aula, equipo, urgencia, cod_tecnico) VALUES (?, ?, ?, ?)'
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'ssii', $aula, $equipo, $urgencia, $codTecnico);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

function obtenerCargaTecnicos(mysqli $con): array
{
    $sql = 'SELECT t.cod_tecnico, t.login, t.especialidad, COUNT(i.id_incidencia) AS total_incidencias
            FROM tecnicos t
            LEFT JOIN incidencias i ON t.cod_tecnico = i.cod_tecnico
            GROUP BY t.cod_tecnico, t.login, t.especialidad
            ORDER BY total_incidencias DESC, t.login ASC';

    $resultado = mysqli_query($con, $sql);
    if (!$resultado) {
        return [];
    }

    $filas = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $filas[] = $fila;
    }

    mysqli_free_result($resultado);
    return $filas;
}
?>