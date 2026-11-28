<?php
// CAPA MODELO - clientes (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

function mdlAgregarCliente($d) {
    return ejecutar("INSERT INTO clientes (nombres, apellido_paterno, apellido_materno, telefono, movil, correo, domicilio)
            VALUES ('".limpiar($d['nombres'])."','".limpiar($d['apellido_paterno'])."','".limpiar($d['apellido_materno'])."',
            '".limpiar($d['telefono'])."','".limpiar($d['movil'])."','".limpiar($d['correo'])."','".limpiar($d['domicilio'])."')");
}

function mdlEditarCliente($id, $d) {
    ejecutar("UPDATE clientes SET nombres='".limpiar($d['nombres'])."', apellido_paterno='".limpiar($d['apellido_paterno'])."',
            apellido_materno='".limpiar($d['apellido_materno'])."', telefono='".limpiar($d['telefono'])."',
            movil='".limpiar($d['movil'])."', correo='".limpiar($d['correo'])."', domicilio='".limpiar($d['domicilio'])."'
            WHERE id_cliente=".intval($id));
}

function mdlEliminarCliente($id) {
    ejecutar("DELETE FROM clientes WHERE id_cliente=".intval($id));
}

function mdlObtenerCliente($id) {
    return consultarUno("SELECT * FROM clientes WHERE id_cliente=".intval($id));
}

// lista de clientes con cuantas mascotas tiene cada uno
function mdlListarClientes($buscar) {
    $b = limpiar($buscar);
    $sql = "SELECT c.*, (SELECT COUNT(*) FROM mascotas m WHERE m.id_cliente = c.id_cliente) AS total_mascotas FROM clientes c";
    if ($b != "") {
        $sql .= " WHERE c.nombres LIKE '%$b%' OR c.apellido_paterno LIKE '%$b%' OR c.apellido_materno LIKE '%$b%' OR c.id_cliente='$b'";
    }
    return consultar($sql . " ORDER BY c.id_cliente");
}

function mdlUltimosClientes($cuantos) {
    return consultar("SELECT * FROM clientes ORDER BY id_cliente DESC LIMIT " . intval($cuantos));
}

function mdlContarClientes() {
    $fila = consultarUno("SELECT COUNT(*) AS total FROM clientes");
    return $fila['total'];
}
?>
