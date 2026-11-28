<?php
// CAPA CONTROLADOR - roles
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/../model/RolModel.php");

function ctrListarRoles() {
    return mdlListarRoles();
}
?>
