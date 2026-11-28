<?php
// CAPA MODELO - especies (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

// todas las especies del catalogo
function mdlListarEspecies() {
    return consultar("SELECT id_especie, nombre FROM especies ORDER BY id_especie");
}

function mdlObtenerEspecie($id) {
    return consultarUno("SELECT id_especie, nombre FROM especies WHERE id_especie=".intval($id));
}
?>
