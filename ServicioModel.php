<?php
// CAPA MODELO - servicios (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

function mdlAgregarServicio($d) {
    return ejecutar("INSERT INTO servicios (nombre, descripcion, costo) VALUES
            ('".limpiar($d['nombre'])."','".limpiar($d['descripcion'])."','".limpiar($d['costo'])."')");
}

function mdlEditarServicio($id, $d) {
    ejecutar("UPDATE servicios SET nombre='".limpiar($d['nombre'])."', descripcion='".limpiar($d['descripcion'])."',
            costo='".limpiar($d['costo'])."' WHERE id_servicio=".intval($id));
}

function mdlEliminarServicio($id) {
    ejecutar("DELETE FROM servicios WHERE id_servicio=".intval($id));
}

function mdlObtenerServicio($id) {
    return consultarUno("SELECT * FROM servicios WHERE id_servicio=".intval($id));
}

function mdlListarServicios($buscar) {
    $b = limpiar($buscar);
    $sql = "SELECT * FROM servicios";
    if ($b != "") {
        $sql .= " WHERE nombre LIKE '%$b%' OR id_servicio='$b'";
    }
    return consultar($sql . " ORDER BY id_servicio");
}

function mdlContarServicios() {
    $fila = consultarUno("SELECT COUNT(*) AS total FROM servicios");
    return $fila['total'];
}
?>
