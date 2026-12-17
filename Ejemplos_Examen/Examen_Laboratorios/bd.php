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
        'SELECT id_prof, login, departamento FROM profesores WHERE login = ? AND clave = ? LIMIT 1'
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

function insertarReserva(mysqli $con, int $numPuesto, string $alumno, string $modulo, int $idProf): bool
{
    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO reservas (num_puesto, alumno, modulo, id_prof)
         VALUES (?, ?, ?, ?)'
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'issi', $numPuesto, $alumno, $modulo, $idProf);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

function obtenerOcupacionProfesores(mysqli $con): array
{
    $sql = 'SELECT p.id_prof,
                   p.login,
                   p.departamento,
                   COUNT(r.id_reserva) AS total_reservas
            FROM profesores p
            LEFT JOIN reservas r ON r.id_prof = p.id_prof
            GROUP BY p.id_prof, p.login, p.departamento
            ORDER BY total_reservas DESC, p.login ASC';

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