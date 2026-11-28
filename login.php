<?php
// VISTA - iniciar sesion
include_once(__DIR__ . "/../controller/UsuarioController.php");
$error = ctrLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Iniciar sesion - Captdog</title>
<link rel="stylesheet" href="css/estilos.css">
<link rel="icon" type="image/png" href="img/favicon.png">
<script src="js/script.js"></script>
</head>
<body class="fondo-login">
<div class="lado-marca">
    <img class="logo-login" src="img/logo.jpg" alt="Captdog">
    <h1>Clinica Veterinaria Capt<span>dog</span></h1>
    <p>Cuidamos a quien te cuida 🐾</p>
</div>
<div class="caja-login">
    <div class="caja-login-interior">
        <h2>Iniciar sesion</h2>
        <p>Escribe tu usuario y contraseña para continuar</p>
        <?php mensaje($error, "error"); ?>
        <form method="post">
            <label>Usuario</label>
            <input type="text" name="usuario" required>
            <label>Contraseña</label>
            <input type="password" name="clave" id="clave" required>
            <label class="ver-clave"><input type="checkbox" onclick="verClave(this)"> Mostrar contraseña</label>
            <button type="submit" name="entrar">Entrar</button>
        </form>
        <small>Administrador: admin / 1234<br>Recepcion: recepcion / 1234</small>
    </div>
</div>
</body>
</html>
