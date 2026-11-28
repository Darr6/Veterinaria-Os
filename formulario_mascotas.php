<?php
// VISTA - formulario para agregar o editar mascotas
// Las especies y razas vienen de la base de datos (por medio del controlador)
include_once(__DIR__ . "/../controller/MascotaController.php");
$datos = ctrFormularioMascota();
$editar = $datos['editar'];
$fotoActual = tieneFoto($editar['foto'] ?? '') ? $editar['foto'] : '';

$titulo = $datos['modo'] . " mascota";
include("header.php");
?>
<div class="encabezado-form">
    <h2>🐶 Mascotas</h2>
    <a class="boton gris" href="mascotas.php">&larr; Volver a la lista</a>
</div>
<?php mensaje($datos['error'], "error"); ?>

<div class="formulario tarjeta-form">
    <h3 class="titulo-form">Formulario Mascota - <?php echo $datos['modo']; ?></h3>
    <div class="avance">
        <div class="barra"><span class="barra-llena"></span></div>
        <small class="texto-avance">Llena los campos con *</small>
    </div>
<form method="post" class="form-dinamico form-con-foto" enctype="multipart/form-data" onsubmit="return validarFormulario(this)">
    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
    <!-- cuadro de la foto a la izquierda -->
    <div class="caja-foto">
        <div class="marco-foto">
            <span id="sin-foto" style="<?php echo $fotoActual == '' ? '' : 'display:none'; ?>">📷<br>Sin foto</span>
            <img id="vista-foto" src="<?php echo $fotoActual; ?>" alt="Foto de la mascota" style="<?php echo $fotoActual == '' ? 'display:none' : ''; ?>">
        </div>
        <label class="boton gris boton-foto">Elegir foto
            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.gif,.webp" onchange="verFoto(this)" hidden>
        </label>
        <small>(opcional)</small>
    </div>
    <div class="rejilla">
        <div class="campo">
            <label>Nombre</label>
            <input type="text" name="nombre" maxlength="40" placeholder="Ej. Firulais" value="<?php echo $editar['nombre'] ?? ''; ?>" required>
        </div>
        <div class="campo">
            <label>Cliente propietario</label>
            <select name="id_cliente" required>
                <option value="">-- Selecciona al dueño --</option>
                <?php foreach ($datos['clientes'] as $c) { ?>
                <option value="<?php echo $c['id_cliente']; ?>" <?php echo (($editar['id_cliente'] ?? '') == $c['id_cliente']) ? "selected" : ""; ?>><?php echo $c['nombres'] . " " . $c['apellido_paterno']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="campo">
            <label>Especie</label>
            <select name="id_especie" id="especie" required onchange="cargarRazas()">
                <option value="">-- Selecciona --</option>
                <?php foreach ($datos['especies'] as $es) { ?>
                <option value="<?php echo $es['id_especie']; ?>" <?php echo (($editar['id_especie'] ?? '') == $es['id_especie']) ? "selected" : ""; ?>><?php echo $es['nombre']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="campo">
            <label>Raza</label>
            <select name="id_raza" id="raza" required>
                <option value="">-- Primero elige la especie --</option>
            </select>
        </div>
        <div class="campo">
            <label>Talla</label>
            <select name="talla" required>
                <option value="">-- Selecciona --</option>
                <?php foreach ($datos['tallas'] as $t) { ?>
                <option <?php echo (($editar['talla'] ?? '') == $t) ? "selected" : ""; ?>><?php echo $t; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="campo">
            <label>Sexo</label>
            <select name="sexo" required>
                <option value="">-- Selecciona --</option>
                <?php foreach ($datos['sexos'] as $s) { ?>
                <option <?php echo (($editar['sexo'] ?? '') == $s) ? "selected" : ""; ?>><?php echo $s; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="campo">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" max="<?php echo date('Y-m-d'); ?>" value="<?php echo $editar['fecha_nacimiento'] ?? ''; ?>" required>
        </div>
        <div class="campo">
            <label>Peso (kg)</label>
            <input type="number" name="peso" step="0.01" min="0.01" placeholder="Ej. 12.50" value="<?php echo $editar['peso'] ?? ''; ?>" required>
        </div>
    </div>
    <div class="botones-form">
        <button type="submit" name="guardar">Aceptar</button>
        <a class="boton gris" href="mascotas.php">Cancelar</a>
    </div>
</form>
</div>
<script>
// razas de cada especie (vienen de la tabla razas de la base de datos)
var razas = <?php echo json_encode($datos['razas']); ?>;
var razaGuardada = <?php echo json_encode((string)($editar['id_raza'] ?? '')); ?>;
cargarRazas();
</script>
<?php include("footer.php"); ?>
