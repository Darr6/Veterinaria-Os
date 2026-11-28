<?php
// ============================================================
//  CAPA CONTROLADOR - razas
//  Recupera las razas de la base de datos (tabla razas).
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/../model/RazaModel.php");

function ctrListarRazas() {
    return mdlListarRazas();
}

function ctrListarRazasDeEspecie($idEspecie) {
    return mdlListarRazasPorEspecie($idEspecie);
}

// razas agrupadas por especie, para el combo dinamico del formulario
// ejemplo: [ 1 => [ [id_raza=>1, nombre=>"Labrador"], ... ], 2 => [...] ]
function ctrRazasPorEspecie() {
    $grupos = array();
    foreach (mdlListarRazas() as $r) {
        $grupos[$r['id_especie']][] = array("id_raza" => $r['id_raza'], "nombre" => $r['nombre']);
    }
    return $grupos;
}

// true si la raza existe y pertenece a esa especie
function ctrRazaEsDeEspecie($idRaza, $idEspecie) {
    if ($idRaza == "") return false;
    $raza = mdlObtenerRaza($idRaza);
    return $raza != null && $raza['id_especie'] == $idEspecie;
}
?>
