<?php
// CAPA MODELO - usuarios (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

// busca un usuario activo con su rol
function mdlBuscarUsuario($usuario, $clave) {
    $u = limpiar($usuario);
    $c = limpiar($clave);
    return consultarUno("SELECT u.nombre_usuario, r.nombre AS rol FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.nombre_usuario='$u' AND u.contrasena='$c' AND u.estatus='activo'");
}
?>
