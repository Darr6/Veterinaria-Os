<?php
// VISTA - lista de empleados (solo administrador)
include_once(__DIR__ . "/../controller/EmpleadoController.php");
$datos = ctrPaginaEmpleados();
$lista = $datos['lista'];

$titulo = "Empleados";
include("header.php");
?>
<h2>🩺 Empleados</h2>
<?php mensaje($datos['msg'], "exito"); ?>

<a class="boton" href="formulario_empleados.php">+ Nuevo empleado</a>

<form method="get" class="buscador" onsubmit="return validarBusqueda(this)">
    <input type="text" name="buscar" placeholder="Buscar por nombre, apellido, rol o ID" value="<?php echo $datos['buscar']; ?>">
    <button type="submit">Buscar</button>
    <a class="boton gris" href="empleados.php">Listar</a>
    <button type="button" class="gris" onclick="window.print()">🖨️ Imprimir</button>
</form>

<table>
<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Telefono</th><th>Correo</th><th>Rol</th><th class="acciones">Acciones</th></tr>
<?php if (count($lista) == 0) { ?>
<tr><td colspan="7">No se encontraron empleados</td></tr>
<?php } ?>
<?php foreach ($lista as $e) { ?>
<tr>
    <td><?php echo $e['id_empleado']; ?></td>
    <td><?php echo $e['nombre']; ?></td>
    <td><?php echo $e['apellido_paterno'] . " " . $e['apellido_materno']; ?></td>
    <td><?php echo $e['telefono']; ?></td>
    <td><?php echo $e['correo']; ?></td>
    <td><?php echo $e['rol']; ?></td>
    <td class="acciones">
        <a href="formulario_empleados.php?editar=<?php echo $e['id_empleado']; ?>">Editar</a>
        <a class="rojo" href="empleados.php?eliminar=<?php echo $e['id_empleado']; ?>" onclick="return confirmarEliminar()">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
<p class="total">Total: <b><?php echo count($lista); ?></b> empleados</p>
<?php include("footer.php"); ?>
