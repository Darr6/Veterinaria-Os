<?php
// CAPA CONTROLADOR - usuarios (iniciar y cerrar sesion)
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/../model/UsuarioModel.php");

// pagina login.php: regresa el mensaje de error (si hay)
function ctrLogin() {
    // si ya inicio sesion lo mandamos al inicio
    if (isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }
    $error = "";
    if (isset($_POST['entrar'])) {
        $fila = mdlBuscarUsuario(campo($_POST, 'usuario'), campo($_POST, 'clave'));
        if ($fila != null) {
            $_SESSION['usuario'] = $fila['nombre_usuario'];
            $_SESSION['rol'] = $fila['rol'];
            header("Location: index.php");
            exit;
        }
        $error = "Usuario o contraseña incorrectos";
    }
    return $error;
}

// pagina logout.php
function ctrCerrarSesion() {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
