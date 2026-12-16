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
 * @return array|null Fila del usuario (id_emp, usuario, turno) o null si no es válido.
 */
function validarUsuario(mysqli $con, string $usuario, string $clave): ?array{
    $stmt = mysqli_prepare(
        $con,
        'SELECT id_emp, usuario, turno FROM empleados WHERE usuario = ? AND clave = ? LIMIT 1'
    );

    if(!$stmt){
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'ss', $usuario, $clave);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = $resultado ? mysqli_fetch_assoc($resultado) : null;
    mysqli_stmt_close($stmt);

    return $usuario ?: null;
}

function insertarPedido(mysqli $con, string $cliente, string $producto, int $kilos, int $idEmp): bool
{
    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO pedidos (cliente, producto, kilos, id_emp) VALUES (?, ?, ?, ?)'
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'ssii', $cliente, $producto, $kilos, $idEmp);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

function obtenerEstadisticaEmpleados(mysqli $con): array
{
    $sql = 'SELECT e.id_emp, e.usuario, e.turno, COUNT(p.id_pedido) AS total_pedidos
            FROM empleados e
            LEFT JOIN pedidos p ON e.id_emp = p.id_emp
            GROUP BY e.id_emp, e.usuario, e.turno
            ORDER BY total_pedidos DESC, e.usuario ASC';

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