<?php
// ============================================================
//  CAPA CONTROLADOR - pagina de inicio (index.php)
//  Junta los datos de los otros controladores para cada rol.
// ============================================================
include_once(__DIR__ . "/Funciones.php");
include_once(__DIR__ . "/ClienteController.php");
include_once(__DIR__ . "/MascotaController.php");
include_once(__DIR__ . "/EmpleadoController.php");
include_once(__DIR__ . "/ServicioController.php");

function ctrPaginaInicio() {
    revisarSesion();
    if (esAdmin()) {
        return array(
            "clientes" => ctrContarClientes(),
            "mascotas" => ctrContarMascotas(),
            "empleados" => ctrContarEmpleados(),
            "servicios" => ctrContarServicios(),
            "recientes" => ctrUltimosClientes(5)
        );
    }
    return array(
        "recientes" => ctrUltimasMascotas(5),
        "servicios" => ctrListarServicios(""),
        "cumples" => ctrCumpleanosDelMes()
    );
}
?>
