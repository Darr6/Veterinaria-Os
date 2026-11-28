<?php
// VISTA - encabezado de todas las paginas (antes de incluirlo se pone $titulo)
$admin = esAdmin();
$actual = paginaActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $titulo; ?> - Captdog</title>
<link rel="stylesheet" href="css/estilos.css">
<link rel="icon" type="image/png" href="img/favicon.png">
<script src="js/script.js"></script>
</head>
<body class="<?php echo $admin ? 'rol-admin' : 'rol-recepcion'; ?>">
<!-- barra lateral con todo el menu a la izquierda -->
<div class="lateral">
    <div class="lateral-marca">
        <div class="logo"><img src="img/logo_icono.png" alt="Captdog"></div>
        <h1>Capt<span>dog</span></h1>
        <small>Clinica Veterinaria</small>
    </div>
    <div class="insignia"><?php echo $admin ? "⚙️ Administrador" : "🛎️ Recepcion"; ?></div>
    <div class="usuario">
        👋 Hola, <b><?php echo $_SESSION['usuario']; ?></b><br>
        📅 <?php echo fechaHoy(); ?>
    </div>
    <div class="menu">
        <a class="<?php echo claseMenu('index.php', $actual); ?>" href="index.php">🏠 Inicio</a>
        <a class="<?php echo claseMenu('clientes.php', $actual); ?>" href="clientes.php">👤 Clientes</a>
        <a class="<?php echo claseMenu('mascotas.php', $actual); ?>" href="mascotas.php">🐶 Mascotas</a>
        <?php if ($admin) { ?>
        <a class="<?php echo claseMenu('empleados.php', $actual); ?>" href="empleados.php">🩺 Empleados</a>
        <a class="<?php echo claseMenu('servicios.php', $actual); ?>" href="servicios.php">💉 Servicios</a>
        <?php } ?>
    </div>
    <a class="salir" href="logout.php">🚪 Cerrar sesion</a>
</div>
<div class="principal">
<div class="contenido">
