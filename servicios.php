<?php
// VISTA - lista de servicios (solo administrador)
include_once(__DIR__ . "/../controller/ServicioController.php");
$datos = ctrPaginaServicios();
$lista = $datos['lista'];

$titulo = "Servicios";
include("header.php");
?>
<h2>💉 Servicios</h2>
<?php mensaje($datos['msg'], "exito"); ?>

<a class="boton" href="formulario_servicios.php">+ Nuevo servicio</a>

<form method="get" class="buscador" onsubmit="return validarBusqueda(this)">
    <input type="text" name="buscar" placeholder="Buscar por nombre o ID" value="<?php echo $datos['buscar']; ?>">
    <button type="submit">Buscar</button>
    <a class="boton gris" href="servicios.php">Listar</a>
    <button type="button" class="gris" onclick="window.print()">🖨️ Imprimir</button>
</form>

<table>
<tr><th>ID</th><th>Nombre</th><th>Descripcion</th><th>Costo</th><th class="acciones">Acciones</th></tr>
<?php if (count($lista) == 0) { ?>
<tr><td colspan="5">No se encontraron servicios</td></tr>
<?php } ?>
<?php foreach ($lista as $s) { ?>
<tr>
    <td><?php echo $s['id_servicio']; ?></td>
    <td><?php echo $s['nombre']; ?></td>
    <td><?php echo $s['descripcion']; ?></td>
    <td>$<?php echo $s['costo']; ?></td>
    <td class="acciones">
        <a href="formulario_servicios.php?editar=<?php echo $s['id_servicio']; ?>">Editar</a>
        <a class="rojo" href="servicios.php?eliminar=<?php echo $s['id_servicio']; ?>" onclick="return confirmarEliminar()">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
<p class="total">Total: <b><?php echo count($lista); ?></b> servicios</p>
<?php include("footer.php"); ?>
