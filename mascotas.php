<?php
// VISTA - lista de mascotas
include_once(__DIR__ . "/../controller/MascotaController.php");
$datos = ctrPaginaMascotas();
$lista = $datos['lista'];

$titulo = "Mascotas";
include("header.php");
?>
<h2>🐶 Mascotas</h2>
<?php mensaje($datos['msg'], "exito"); ?>

<a class="boton" href="formulario_mascotas.php">+ Nueva mascota</a>

<form method="get" class="buscador" onsubmit="return validarBusqueda(this)">
    <input type="text" name="buscar" placeholder="Buscar por nombre, ID, especie, raza o propietario" value="<?php echo $datos['buscar']; ?>">
    <button type="submit">Buscar</button>
    <a class="boton gris" href="mascotas.php">Listar</a>
    <button type="button" class="gris" onclick="window.print()">🖨️ Imprimir</button>
</form>

<table>
<tr><th>ID</th><th>Foto</th><th>Nombre</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Edad</th><th>Peso</th><th>Propietario</th><th class="acciones">Acciones</th></tr>
<?php if (count($lista) == 0) { ?>
<tr><td colspan="10">No se encontraron mascotas</td></tr>
<?php } ?>
<?php foreach ($lista as $m) { ?>
<tr>
    <td><?php echo $m['id_mascota']; ?></td>
    <td><?php if (tieneFoto($m['foto'])) { ?><img class="foto" src="<?php echo $m['foto']; ?>"><?php } else { ?>-<?php } ?></td>
    <td><?php echo $m['nombre']; ?></td>
    <td><?php echo $m['especie']; ?></td>
    <td><?php echo $m['raza']; ?></td>
    <td><?php echo $m['sexo']; ?></td>
    <td><?php echo calcularEdad($m['fecha_nacimiento']); ?></td>
    <td><?php echo $m['peso']; ?> kg</td>
    <td><?php echo $m['dueno']; ?></td>
    <td class="acciones">
        <a href="formulario_mascotas.php?editar=<?php echo $m['id_mascota']; ?>">Editar</a>
        <?php if (esAdmin()) { ?>
        <a class="rojo" href="mascotas.php?eliminar=<?php echo $m['id_mascota']; ?>" onclick="return confirmarEliminar()">Eliminar</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>
<p class="total">Total: <b><?php echo count($lista); ?></b> mascotas</p>
<?php include("footer.php"); ?>
