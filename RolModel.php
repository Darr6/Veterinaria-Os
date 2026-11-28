<?php
// CAPA MODELO - roles (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

function mdlListarRoles() {
    return consultar("SELECT * FROM roles ORDER BY nombre");
}
?>
