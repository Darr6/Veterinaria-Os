<?php
// VISTA - lista de clientes
include_once(__DIR__ . "/../controller/ClienteController.php");
$datos = ctrPaginaClientes();
$lista = $datos['lista'];

$titulo = "Clientes";
include("header.php");
?>
<h2>👤 Clientes</h2>
<?php mensaje($datos['msg'], "exito"); ?>

<a class="boton" href="formulario_clientes.php">+ Nuevo cliente</a>

<form method="get" class="buscador" onsubmit="return validarBusqueda(this)">
    <input type="text" name="buscar" placeholder="Buscar por nombre, apellido o ID" value="<?php echo $datos['buscar']; ?>">
    <button type="submit">Buscar</button>
    <a class="boton gris" href="clientes.php">Listar</a>
    <button type="button" class="gris" onclick="window.print()">🖨️ Imprimir</button>
</form>

<table>
<tr><th>ID</th><th>Nombres</th><th>Apellidos</th><th>Telefono</th><th>Movil</th><th>Correo</th><th>Mascotas</th><th class="acciones">Acciones</th></tr>
<?php if (count($lista) == 0) { ?>
<tr><td colspan="8">No se encontraron clientes</td></tr>
<?php } ?>
<?php foreach ($lista as $c) { ?>
<tr>
    <td><?php echo $c['id_cliente']; ?></td>
    <td><?php echo $c['nombres']; ?></td>
    <td><?php echo $c['apellido_paterno'] . " " . $c['apellido_materno']; ?></td>
    <td><?php echo $c['telefono']; ?></td>
    <td><?php echo $c['movil']; ?></td>
    <td><?php echo $c['correo']; ?></td>
    <td class="centro">🐾 <?php echo $c['total_mascotas']; ?></td>
    <td class="acciones">
        <a href="formulario_clientes.php?editar=<?php echo $c['id_cliente']; ?>">Editar</a>
        <?php if (esAdmin()) { ?>
        <a class="rojo" href="clientes.php?eliminar=<?php echo $c['id_cliente']; ?>" onclick="return confirmarEliminarCliente(<?php echo $c['total_mascotas']; ?>)">Eliminar</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>
<p class="total">Total: <b><?php echo count($lista); ?></b> clientes</p>
<?php include("footer.php"); ?>
