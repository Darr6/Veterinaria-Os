<?php
// VISTA - formulario para agregar o editar clientes
include_once(__DIR__ . "/../controller/ClienteController.php");
$datos = ctrFormularioCliente();
$editar = $datos['editar'];

$titulo = $datos['modo'] . " cliente";
include("header.php");
?>
<div class="encabezado-form">
    <h2>👤 Clientes</h2>
    <a class="boton gris" href="clientes.php">&larr; Volver a la lista</a>
</div>
<?php mensaje($datos['error'], "error"); ?>

<div class="formulario tarjeta-form">
    <h3 class="titulo-form">Formulario Cliente - <?php echo $datos['modo']; ?></h3>
    <div class="avance">
        <div class="barra"><span class="barra-llena"></span></div>
        <small class="texto-avance">Llena los campos con *</small>
    </div>
<form method="post" class="rejilla form-dinamico" onsubmit="return validarFormulario(this)">
    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
    <div class="campo">
        <label>Nombres</label>
        <input type="text" name="nombres" maxlength="40" placeholder="Ej. Juan Carlos" value="<?php echo $editar['nombres'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Apellido paterno</label>
        <input type="text" name="apellido_paterno" maxlength="40" placeholder="Ej. Ramirez" value="<?php echo $editar['apellido_paterno'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Apellido materno</label>
        <input type="text" name="apellido_materno" maxlength="40" placeholder="Ej. Lopez" value="<?php echo $editar['apellido_materno'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Telefono</label>
        <input type="text" name="telefono" maxlength="10" pattern="[0-9]{10}" class="tel" placeholder="10 digitos" value="<?php echo $editar['telefono'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Movil</label>
        <input type="text" name="movil" maxlength="10" pattern="[0-9]{10}" class="tel" placeholder="10 digitos" value="<?php echo $editar['movil'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Correo electronico</label>
        <input type="email" name="correo" maxlength="60" placeholder="ejemplo@correo.com" value="<?php echo $editar['correo'] ?? ''; ?>" required>
    </div>
    <div class="campo completo">
        <label>Domicilio</label>
        <input type="text" name="domicilio" maxlength="100" placeholder="Calle, numero y colonia" value="<?php echo $editar['domicilio'] ?? ''; ?>" required>
    </div>
    <div class="botones-form">
        <button type="submit" name="guardar">Aceptar</button>
        <a class="boton gris" href="clientes.php">Cancelar</a>
    </div>
</form>
</div>
<?php include("footer.php"); ?>
