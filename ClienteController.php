<?php
// ============================================================
//  CAPA CONTROLADOR - clientes
//  Recibe lo que manda la vista, valida y llama al modelo.
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/../model/ClienteModel.php");

function ctrValidarCliente($d) {
    $e = validarTexto(campo($d, 'nombres'), "nombres", 40);
    if ($e == "") $e = validarTexto(campo($d, 'apellido_paterno'), "apellido paterno", 40);
    if ($e == "") $e = validarTexto(campo($d, 'apellido_materno'), "apellido materno", 40);
    if ($e == "") $e = validarTelefono(campo($d, 'telefono'), "telefono");
    if ($e == "") $e = validarTelefono(campo($d, 'movil'), "movil");
    if ($e == "") $e = validarCorreo(campo($d, 'correo'));
    if ($e == "") $e = validarTexto(campo($d, 'domicilio'), "domicilio", 100);
    return $e;
}

function ctrListarClientes($buscar = "") {
    return mdlListarClientes($buscar);
}

function ctrUltimosClientes($cuantos) {
    return mdlUltimosClientes($cuantos);
}

function ctrContarClientes() {
    return mdlContarClientes();
}

// pagina clientes.php (lista, buscar y eliminar)
function ctrPaginaClientes() {
    revisarSesion();
    $msg = tomarMensaje();
    // solo el administrador puede eliminar
    if (isset($_GET['eliminar']) && esAdmin()) {
        mdlEliminarCliente($_GET['eliminar']);
        $msg = "Cliente eliminado";
    }
    $buscar = campo($_GET, 'buscar');
    return array(
        "msg" => $msg,
        "buscar" => $buscar,
        "lista" => mdlListarClientes($buscar)
    );
}

// pagina formulario_clientes.php (agregar y editar)
function ctrFormularioCliente() {
    revisarSesion();
    $error = "";
    $editar = null;

    if (isset($_POST['guardar'])) {
        $error = ctrValidarCliente($_POST);
        if ($error == "") {
            if (campo($_POST, 'id') == "") {
                $nuevo = mdlAgregarCliente($_POST);
                redirigir("clientes.php", "Cliente agregado con el ID " . $nuevo);
            } else {
                mdlEditarCliente($_POST['id'], $_POST);
                redirigir("clientes.php", "Cliente actualizado");
            }
        }
        // si hubo error se regresan los datos que escribio
        $editar = $_POST;
        $editar['id_cliente'] = campo($_POST, 'id');
    } else if (isset($_GET['editar'])) {
        $editar = mdlObtenerCliente($_GET['editar']);
    }

    $id = $editar['id_cliente'] ?? '';
    return array(
        "error" => $error,
        "editar" => $editar,
        "id" => $id,
        "modo" => $id == "" ? "Nuevo" : "Editar"
    );
}
?>
