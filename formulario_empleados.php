<?php
// VISTA - formulario para agregar o editar empleados
include_once(__DIR__ . "/../controller/EmpleadoController.php");
$datos = ctrFormularioEmpleado();
$editar = $datos['editar'];

$titulo = $datos['modo'] . " empleado";
include("header.php");
?>
<div class="encabezado-form">
    <h2>🩺 Empleados</h2>
    <a class="boton gris" href="empleados.php">&larr; Volver a la lista</a>
</div>
<?php mensaje($datos['error'], "error"); ?>

<div class="formulario tarjeta-form">
    <h3 class="titulo-form">Formulario Empleado - <?php echo $datos['modo']; ?></h3>
    <div class="avance">
        <div class="barra"><span class="barra-llena"></span></div>
        <small class="texto-avance">Llena los campos con *</small>
    </div>
<form method="post" class="rejilla form-dinamico" onsubmit="return validarFormulario(this)">
    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
    <div class="campo">
        <label>Nombre</label>
        <input type="text" name="nombre" maxlength="40" placeholder="Ej. Ana" value="<?php echo $editar['nombre'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Apellido paterno</label>
        <input type="text" name="apellido_paterno" maxlength="40" placeholder="Ej. Torres" value="<?php echo $editar['apellido_paterno'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Apellido materno</label>
        <input type="text" name="apellido_materno" maxlength="40" placeholder="Ej. Diaz" value="<?php echo $editar['apellido_materno'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Telefono</label>
        <input type="text" name="telefono" maxlength="10" pattern="[0-9]{10}" class="tel" placeholder="10 digitos" value="<?php echo $editar['telefono'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Correo electronico</label>
        <input type="email" name="correo" maxlength="60" placeholder="ejemplo@correo.com" value="<?php echo $editar['correo'] ?? ''; ?>" required>
    </div>
    <div class="campo">
        <label>Cedula (opcional)</label>
        <input type="text" name="cedula" maxlength="20" placeholder="Solo veterinarios" value="<?php echo $editar['cedula'] ?? ''; ?>">
    </div>
    <div class="campo">
        <label>Rol</label>
        <select name="id_rol" required>
            <option value="">-- Selecciona --</option>
            <?php foreach ($datos['roles'] as $r) { ?>
            <option value="<?php echo $r['id_rol']; ?>" <?php echo (($editar['id_rol'] ?? '') == $r['id_rol']) ? "selected" : ""; ?>><?php echo $r['nombre']; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="botones-form">
        <button type="submit" name="guardar">Aceptar</button>
        <a class="boton gris" href="empleados.php">Cancelar</a>
    </div>
</form>
</div>
<?php include("footer.php"); ?>
