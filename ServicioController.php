<?php
// ============================================================
//  CAPA CONTROLADOR - servicios
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/../model/ServicioModel.php");

function ctrValidarServicio($d) {
    $e = validarTexto(campo($d, 'nombre'), "nombre", 50);
    if ($e == "") $e = validarTexto(campo($d, 'descripcion'), "descripcion", 200);
    if ($e == "") $e = validarNumero(campo($d, 'costo'), "costo");
    return $e;
}

function ctrListarServicios($buscar = "") {
    return mdlListarServicios($buscar);
}

function ctrContarServicios() {
    return mdlContarServicios();
}

// pagina servicios.php (solo administrador)
function ctrPaginaServicios() {
    revisarSesion();
    soloAdmin();
    $msg = tomarMensaje();
    if (isset($_GET['eliminar'])) {
        mdlEliminarServicio($_GET['eliminar']);
        $msg = "Servicio eliminado";
    }
    $buscar = campo($_GET, 'buscar');
    return array(
        "msg" => $msg,
        "buscar" => $buscar,
        "lista" => mdlListarServicios($buscar)
    );
}

// pagina formulario_servicios.php (solo administrador)
function ctrFormularioServicio() {
    revisarSesion();
    soloAdmin();
    $error = "";
    $editar = null;

    if (isset($_POST['guardar'])) {
        $error = ctrValidarServicio($_POST);
        if ($error == "") {
            if (campo($_POST, 'id') == "") {
                $nuevo = mdlAgregarServicio($_POST);
                redirigir("servicios.php", "Servicio agregado con el ID " . $nuevo);
            } else {
                mdlEditarServicio($_POST['id'], $_POST);
                redirigir("servicios.php", "Servicio actualizado");
            }
        }
        $editar = $_POST;
        $editar['id_servicio'] = campo($_POST, 'id');
    } else if (isset($_GET['editar'])) {
        $editar = mdlObtenerServicio($_GET['editar']);
    }

    $id = $editar['id_servicio'] ?? '';
    return array(
        "error" => $error,
        "editar" => $editar,
        "id" => $id,
        "modo" => $id == "" ? "Nuevo" : "Editar"
    );
}
?>
