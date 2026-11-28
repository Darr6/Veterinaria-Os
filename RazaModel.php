<?php
// CAPA MODELO - razas (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

// todas las razas con el nombre de su especie
function mdlListarRazas() {
    return consultar("SELECT r.id_raza, r.nombre, r.id_especie, e.nombre AS especie
            FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie
            ORDER BY e.id_especie, (r.nombre = 'Otro'), r.nombre");
}

// solo las razas de una especie
function mdlListarRazasPorEspecie($idEspecie) {
    return consultar("SELECT id_raza, nombre FROM razas WHERE id_especie=".intval($idEspecie)."
            ORDER BY (nombre = 'Otro'), nombre");
}

function mdlObtenerRaza($id) {
    return consultarUno("SELECT * FROM razas WHERE id_raza=".intval($id));
}
?>
