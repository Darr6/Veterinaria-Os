<?php
// ============================================================
//  CAPA CONTROLADOR - funciones generales
//  Sesion, roles, mensajes, validaciones y fechas.
//  Todos los controladores incluyen este archivo.
// ============================================================
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// hora de Mexico para que las fechas salgan bien
date_default_timezone_set("America/Mexico_City");

// ---------- sesion ----------
function revisarSesion() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit;
    }
}

// ---------- fotos ----------
// regresa true solo si la mascota tiene foto y el archivo de verdad existe en view/fotos
// (asi no sale una imagen rota si la foto nunca se guardo)
function tieneFoto($ruta) {
    return $ruta != "" && is_file(__DIR__ . "/../view/" . $ruta);
}

// ---------- roles ----------
function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] == "administrador";
}

// solo el administrador puede entrar, si no lo regresa al inicio
function soloAdmin() {
    if (!esAdmin()) {
        header("Location: index.php");
        exit;
    }
}

// ---------- mensajes ----------
function mensaje($texto, $tipo) {
    if ($texto != "") {
        echo "<div class='$tipo'>$texto</div>";
    }
}

// guarda un mensaje y manda a otra pagina
function redirigir($pagina, $mensaje) {
    $_SESSION['msg'] = $mensaje;
    header("Location: $pagina");
    exit;
}

// lee el mensaje que dejo la pagina anterior (y lo borra)
function tomarMensaje() {
    $msg = "";
    if (isset($_SESSION['msg'])) {
        $msg = $_SESSION['msg'];
        unset($_SESSION['msg']);
    }
    return $msg;
}

// valor de un campo del formulario sin espacios (o vacio si no viene)
function campo($d, $nombre) {
    return isset($d[$nombre]) ? trim($d[$nombre]) : "";
}

// ---------- menu ----------
function paginaActual() {
    return basename($_SERVER['PHP_SELF']);
}

// marca en el menu la seccion donde estamos
function claseMenu($pagina, $actual) {
    $form = "formulario_" . str_replace(".php", "", $pagina) . ".php";
    return ($actual == $pagina || $actual == $form) ? "activo" : "";
}

// ---------- validaciones ----------
function validarTexto($valor, $nombre, $max) {
    if ($valor == "") return "El campo $nombre es obligatorio";
    if (strlen($valor) > $max) return "El campo $nombre debe tener maximo $max caracteres";
    return "";
}

function validarTelefono($valor, $nombre) {
    if ($valor == "") return "El campo $nombre es obligatorio";
    if (!preg_match("/^[0-9]{10}$/", $valor)) return "El campo $nombre debe tener 10 digitos";
    return "";
}

function validarCorreo($valor) {
    if ($valor == "") return "El campo correo es obligatorio";
    if (!filter_var($valor, FILTER_VALIDATE_EMAIL) || strlen($valor) > 60) return "El correo no es valido";
    return "";
}

function validarNumero($valor, $nombre) {
    if ($valor == "") return "El campo $nombre es obligatorio";
    if (!preg_match("/^[0-9]+(\.[0-9]{1,2})?$/", $valor) || $valor <= 0) return "El campo $nombre debe ser mayor a 0 con maximo 2 decimales";
    return "";
}

// ---------- fechas ----------
// calcula la edad de la mascota con su fecha de nacimiento
function calcularEdad($fecha) {
    if ($fecha == "") return "-";
    $nacimiento = new DateTime($fecha);
    $hoy = new DateTime();
    $dif = $nacimiento->diff($hoy);
    if ($dif->y > 0) return $dif->y . ($dif->y == 1 ? " año" : " años");
    if ($dif->m > 0) return $dif->m . ($dif->m == 1 ? " mes" : " meses");
    return "Recien nacido";
}

// fecha de hoy en español, ejemplo: Viernes 13 de noviembre de 2026
function fechaHoy() {
    $dias = array("Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado");
    $meses = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio",
                   "agosto", "septiembre", "octubre", "noviembre", "diciembre");
    return $dias[date("w")] . " " . date("j") . " de " . $meses[date("n") - 1] . " de " . date("Y");
}
?>
