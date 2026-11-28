<?php
// ============================================================
//  CAPA CONTROLADOR - empleados (solo administrador)
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/RolController.php");
include_once(__DIR__ . "/../model/EmpleadoModel.php");

function ctrValidarEmpleado($d) {
    $e = validarTexto(campo($d, 'nombre'), "nombre", 40);
    if ($e == "") $e = validarTexto(campo($d, 'apellido_paterno'), "apellido paterno", 40);
    if ($e == "") $e = validarTexto(campo($d, 'apellido_materno'), "apellido materno", 40);
    if ($e == "") $e = validarTelefono(campo($d, 'telefono'), "telefono");
    if ($e == "") $e = validarCorreo(campo($d, 'correo'));
    if ($e == "" && strlen(campo($d, 'cedula')) > 20) $e = "La cedula debe tener maximo 20 caracteres";
    if ($e == "" && campo($d, 'id_rol') == "") $e = "Debe elegir un rol";
    return $e;
}

function ctrContarEmpleados() {
    return mdlContarEmpleados();
}

// pagina empleados.php
function ctrPaginaEmpleados() {
    revisarSesion();
    soloAdmin();
    $msg = tomarMensaje();
    if (isset($_GET['eliminar'])) {
        mdlEliminarEmpleado($_GET['eliminar']);
        $msg = "Empleado eliminado";
    }
    $buscar = campo($_GET, 'buscar');
    return array(
        "msg" => $msg,
        "buscar" => $buscar,
        "lista" => mdlListarEmpleados($buscar)
    );
}

// pagina formulario_empleados.php
function ctrFormularioEmpleado() {
    revisarSesion();
    soloAdmin();
    $error = "";
    $editar = null;

    if (isset($_POST['guardar'])) {
        $error = ctrValidarEmpleado($_POST);
        if ($error == "") {
            if (campo($_POST, 'id') == "") {
                $nuevo = mdlAgregarEmpleado($_POST);
                redirigir("empleados.php", "Empleado agregado con el ID " . $nuevo);
            } else {
                mdlEditarEmpleado($_POST['id'], $_POST);
                redirigir("empleados.php", "Empleado actualizado");
            }
        }
        $editar = $_POST;
        $editar['id_empleado'] = campo($_POST, 'id');
    } else if (isset($_GET['editar'])) {
        $editar = mdlObtenerEmpleado($_GET['editar']);
    }

    $id = $editar['id_empleado'] ?? '';
    return array(
        "error" => $error,
        "editar" => $editar,
        "id" => $id,
        "modo" => $id == "" ? "Nuevo" : "Editar",
        "roles" => ctrListarRoles()
    );
}
?>
