<?php
// ============================================================
//  CAPA CONTROLADOR - especies
//  Recupera las especies de la base de datos (tabla especies).
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/../model/EspecieModel.php");

function ctrListarEspecies() {
    return mdlListarEspecies();
}

function ctrObtenerEspecie($id) {
    return mdlObtenerEspecie($id);
}

// true si la especie existe en la base de datos
function ctrExisteEspecie($id) {
    return $id != "" && mdlObtenerEspecie($id) != null;
}
?>
