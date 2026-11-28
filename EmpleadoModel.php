<?php
// CAPA MODELO - empleados (solo consultas a la base de datos)
include_once(__DIR__ . "/conexion.php");

function mdlAgregarEmpleado($d) {
    return ejecutar("INSERT INTO empleados (nombre, apellido_paterno, apellido_materno, telefono, correo, cedula, id_rol)
            VALUES ('".limpiar($d['nombre'])."','".limpiar($d['apellido_paterno'])."','".limpiar($d['apellido_materno'])."',
            '".limpiar($d['telefono'])."','".limpiar($d['correo'])."','".limpiar($d['cedula'])."',".intval($d['id_rol']).")");
}

function mdlEditarEmpleado($id, $d) {
    ejecutar("UPDATE empleados SET nombre='".limpiar($d['nombre'])."', apellido_paterno='".limpiar($d['apellido_paterno'])."',
            apellido_materno='".limpiar($d['apellido_materno'])."', telefono='".limpiar($d['telefono'])."',
            correo='".limpiar($d['correo'])."', cedula='".limpiar($d['cedula'])."', id_rol=".intval($d['id_rol'])."
            WHERE id_empleado=".intval($id));
}

function mdlEliminarEmpleado($id) {
    ejecutar("DELETE FROM empleados WHERE id_empleado=".intval($id));
}

function mdlObtenerEmpleado($id) {
    return consultarUno("SELECT * FROM empleados WHERE id_empleado=".intval($id));
}

function mdlListarEmpleados($buscar) {
    $b = limpiar($buscar);
    $sql = "SELECT e.*, r.nombre AS rol FROM empleados e INNER JOIN roles r ON e.id_rol = r.id_rol";
    if ($b != "") {
        $sql .= " WHERE e.nombre LIKE '%$b%' OR e.apellido_paterno LIKE '%$b%' OR e.apellido_materno LIKE '%$b%'
                  OR r.nombre LIKE '%$b%' OR e.id_empleado='$b'";
    }
    return consultar($sql . " ORDER BY e.id_empleado");
}

function mdlContarEmpleados() {
    $fila = consultarUno("SELECT COUNT(*) AS total FROM empleados");
    return $fila['total'];
}
?>
