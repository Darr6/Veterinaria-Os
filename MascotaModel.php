<?php
// CAPA MODELO - mascotas (solo consultas a la base de datos)
// La especie y la raza se sacan de las tablas "especies" y "razas".
include_once(__DIR__ . "/conexion.php");

// parte del SELECT que se repite: mascota + raza + especie + dueño
function mdlSqlMascotas() {
    return "SELECT m.*, r.nombre AS raza, r.id_especie, e.nombre AS especie,
            CONCAT(c.nombres,' ',c.apellido_paterno) AS dueno
            FROM mascotas m
            INNER JOIN razas r ON m.id_raza = r.id_raza
            INNER JOIN especies e ON r.id_especie = e.id_especie
            INNER JOIN clientes c ON m.id_cliente = c.id_cliente";
}

function mdlAgregarMascota($d, $foto) {
    return ejecutar("INSERT INTO mascotas (nombre, id_raza, talla, sexo, fecha_nacimiento, peso, foto, id_cliente)
            VALUES ('".limpiar($d['nombre'])."',".intval($d['id_raza']).",'".limpiar($d['talla'])."',
            '".limpiar($d['sexo'])."','".limpiar($d['fecha_nacimiento'])."','".limpiar($d['peso'])."',
            '".limpiar($foto)."',".intval($d['id_cliente']).")");
}

function mdlEditarMascota($id, $d, $foto) {
    $sql = "UPDATE mascotas SET nombre='".limpiar($d['nombre'])."', id_raza=".intval($d['id_raza']).",
            talla='".limpiar($d['talla'])."', sexo='".limpiar($d['sexo'])."',
            fecha_nacimiento='".limpiar($d['fecha_nacimiento'])."',
            peso='".limpiar($d['peso'])."', id_cliente=".intval($d['id_cliente']);
    if ($foto != "") $sql .= ", foto='".limpiar($foto)."'";
    ejecutar($sql . " WHERE id_mascota=".intval($id));
}

function mdlEliminarMascota($id) {
    ejecutar("DELETE FROM mascotas WHERE id_mascota=".intval($id));
}

function mdlObtenerMascota($id) {
    return consultarUno(mdlSqlMascotas() . " WHERE m.id_mascota=".intval($id));
}

function mdlListarMascotas($buscar) {
    $b = limpiar($buscar);
    $sql = mdlSqlMascotas();
    if ($b != "") {
        $sql .= " WHERE m.nombre LIKE '%$b%' OR m.id_mascota='$b' OR c.nombres LIKE '%$b%'
                  OR c.apellido_paterno LIKE '%$b%' OR e.nombre LIKE '%$b%' OR r.nombre LIKE '%$b%'";
    }
    return consultar($sql . " ORDER BY m.id_mascota");
}

function mdlUltimasMascotas($cuantas) {
    return consultar(mdlSqlMascotas() . " ORDER BY m.id_mascota DESC LIMIT " . intval($cuantas));
}

// mascotas que cumplen años en el mes indicado
function mdlCumpleanosDelMes($mes) {
    return consultar(mdlSqlMascotas() . " WHERE MONTH(m.fecha_nacimiento) = " . intval($mes) . "
            ORDER BY DAY(m.fecha_nacimiento)");
}

function mdlContarMascotas() {
    $fila = consultarUno("SELECT COUNT(*) AS total FROM mascotas");
    return $fila['total'];
}
?>
