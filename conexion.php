<?php
// ============================================================
//  CAPA MODELO - conexion a la base de datos
//  Aqui solo hay funciones que hablan con MySQL.
// ============================================================

// abre la conexion una sola vez y la reutiliza
function conectar() {
    static $con = null;
    if ($con === null) {
        $servidor = "localhost";
        $usuario = "root";
        $clave = "admin";
        $base = "veterinaria";
        $con = mysqli_connect($servidor, $usuario, $clave, $base);
        if (!$con) {
            die("Error al conectar: " . mysqli_connect_error());
        }
        mysqli_set_charset($con, "utf8mb4");
    }
    return $con;
}

// limpia un dato antes de meterlo en el SQL
function limpiar($dato) {
    return mysqli_real_escape_string(conectar(), trim((string)$dato));
}

// ejecuta un SELECT y regresa TODAS las filas en un arreglo
function consultar($sql) {
    $res = mysqli_query(conectar(), $sql);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

// ejecuta un SELECT y regresa SOLO una fila (o null)
function consultarUno($sql) {
    $res = mysqli_query(conectar(), $sql);
    $fila = mysqli_fetch_assoc($res);
    return $fila ? $fila : null;
}

// ejecuta INSERT, UPDATE o DELETE y regresa el ultimo ID insertado
function ejecutar($sql) {
    $con = conectar();
    mysqli_query($con, $sql);
    return mysqli_insert_id($con);
}
?>
