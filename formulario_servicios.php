<?php
// VISTA - formulario para agregar o editar servicios
include_once(__DIR__ . "/../controller/ServicioController.php");
$datos = ctrFormularioServicio();
$editar = $datos['editar'];

$titulo = $datos['modo'] . " servicio";
include("header.php");
?>
<div class="encabezado-form">
    <h2>💉 Servicios</h2>
    <a class="boton gris" href="servicios.php">&larr; Volver a la lista</a>
</div>
<?php mensaje($datos['error'], "error"); ?>

<div class="formulario tarjeta-form">
    <h3 class="titulo-form">Formulario Servicio - <?php echo $datos['modo']; ?></h3>
    <div class="avance">
        <div class="barra"><span class="barra-llena"></span></div>
        <small class="texto-avance">Llena los campos con *</small>
    </div>
<form method="post" class="rejilla form-dinamico" onsubmit="return validarFormulario(this)">
    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
    <div class="campo">
        <label>Nombre</label>
        <input type="text" name="nombre" maxlength="50" placeholder="Ej. Baño y corte" value="<?php echo $editar['nombre'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Costo</label>
        <input type="number" name="costo" step="0.01" min="0.01" placeholder="Ej. 250.00" value="<?php echo $editar['costo'] ?? ''; ?>" required>
    </div>
    <div class="campo completo">
        <label>Descripcion</label>
        <textarea name="descripcion" maxlength="200" rows="4" placeholder="Que incluye el servicio" oninput="contarLetras(this)" required><?php echo $editar['descripcion'] ?? ''; ?></textarea>
        <small class="contador-letras">0 / 200 letras</small>
    </div>
    <div class="botones-form">
        <button type="submit" name="guardar">Aceptar</button>
        <a class="boton gris" href="servicios.php">Cancelar</a>
    </div>
</form>
</div>
<?php include("footer.php"); ?>
