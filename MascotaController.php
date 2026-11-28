<?php
// ============================================================
//  CAPA CONTROLADOR - mascotas
//  Usa los controladores de clientes, especies y razas
//  para llenar los combos del formulario.
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/ClienteController.php");
include_once(__DIR__ . "/EspecieController.php");
include_once(__DIR__ . "/RazaController.php");
include_once(__DIR__ . "/../model/MascotaModel.php");

function ctrTallas() {
    return array("Chica", "Mediana", "Grande", "No aplica");
}

function ctrSexos() {
    return array("Macho", "Hembra");
}

function ctrValidarMascota($d) {
    $e = validarTexto(campo($d, 'nombre'), "nombre", 40);
    if ($e == "" && !ctrExisteEspecie(campo($d, 'id_especie'))) $e = "Debe elegir una especie";
    if ($e == "" && !ctrRazaEsDeEspecie(campo($d, 'id_raza'), campo($d, 'id_especie'))) $e = "Debe elegir una raza de esa especie";
    if ($e == "" && !in_array(campo($d, 'talla'), ctrTallas())) $e = "Debe elegir una talla";
    if ($e == "" && !in_array(campo($d, 'sexo'), ctrSexos())) $e = "Debe elegir el sexo";
    if ($e == "" && campo($d, 'fecha_nacimiento') == "") $e = "La fecha de nacimiento es obligatoria";
    if ($e == "" && campo($d, 'fecha_nacimiento') > date("Y-m-d")) $e = "La fecha de nacimiento no puede ser posterior a hoy";
    if ($e == "") $e = validarNumero(campo($d, 'peso'), "peso");
    if ($e == "" && campo($d, 'id_cliente') == "") $e = "Debe elegir el cliente propietario";
    return $e;
}

// guarda la foto en view/fotos y regresa la ruta ("" si no hay, "error" si no se pudo)
function ctrSubirFoto() {
    if (!isset($_FILES['foto']) || $_FILES['foto']['name'] == "") {
        return "";
    }
    // el archivo no llego bien (por ejemplo, pesa mas de lo que permite PHP)
    if ($_FILES['foto']['error'] != UPLOAD_ERR_OK) {
        return "error";
    }
    // revisamos la extension (el "type" que manda el navegador no siempre es confiable)
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if ($ext == "jpeg") $ext = "jpg";
    if (!in_array($ext, array("jpg", "png", "gif", "webp"))) {
        return "error";
    }
    if (@getimagesize($_FILES['foto']['tmp_name']) === false) {
        return "error";
    }
    // si la carpeta fotos no existe la creamos (antes no existia y la foto no se guardaba)
    $carpeta = __DIR__ . "/../view/fotos/";
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }
    // nombre corto para que quepa en la columna foto VARCHAR(100)
    $archivo = time() . "_" . mt_rand(1000, 9999) . "." . $ext;
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $carpeta . $archivo)) {
        return "error";
    }
    return "fotos/" . $archivo;
}

function ctrUltimasMascotas($cuantas) {
    return mdlUltimasMascotas($cuantas);
}

function ctrCumpleanosDelMes() {
    return mdlCumpleanosDelMes(date("n"));
}

function ctrContarMascotas() {
    return mdlContarMascotas();
}

// pagina mascotas.php (lista, buscar y eliminar)
function ctrPaginaMascotas() {
    revisarSesion();
    $msg = tomarMensaje();
    // solo el administrador puede eliminar
    if (isset($_GET['eliminar']) && esAdmin()) {
        mdlEliminarMascota($_GET['eliminar']);
        $msg = "Mascota eliminada";
    }
    $buscar = campo($_GET, 'buscar');
    return array(
        "msg" => $msg,
        "buscar" => $buscar,
        "lista" => mdlListarMascotas($buscar)
    );
}

// pagina formulario_mascotas.php (agregar y editar)
function ctrFormularioMascota() {
    revisarSesion();
    $error = "";
    $editar = null;

    if (isset($_POST['guardar'])) {
        $error = ctrValidarMascota($_POST);
        $foto = "";
        if ($error == "") {
            $foto = ctrSubirFoto();
            if ($foto == "error") $error = "No se pudo guardar la foto. Debe ser una imagen jpg, png, gif o webp y no muy pesada";
        }
        if ($error == "") {
            if (campo($_POST, 'id') == "") {
                $nuevo = mdlAgregarMascota($_POST, $foto);
                redirigir("mascotas.php", "Mascota agregada con el ID " . $nuevo);
            } else {
                mdlEditarMascota($_POST['id'], $_POST, $foto);
                redirigir("mascotas.php", "Mascota actualizada");
            }
        }
        $editar = $_POST;
        $editar['id_mascota'] = campo($_POST, 'id');
        // conservamos la foto que ya tenia
        if ($editar['id_mascota'] != "") {
            $anterior = mdlObtenerMascota($editar['id_mascota']);
            $editar['foto'] = $anterior['foto'] ?? '';
        }
    } else if (isset($_GET['editar'])) {
        $editar = mdlObtenerMascota($_GET['editar']);
    }

    $id = $editar['id_mascota'] ?? '';
    return array(
        "error" => $error,
        "editar" => $editar,
        "id" => $id,
        "modo" => $id == "" ? "Nueva" : "Editar",
        "clientes" => ctrListarClientes(""),
        "especies" => ctrListarEspecies(),
        "razas" => ctrRazasPorEspecie(),
        "tallas" => ctrTallas(),
        "sexos" => ctrSexos()
    );
}
?>
