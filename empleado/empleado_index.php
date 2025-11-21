<?php
session_start();

// VALIDAR QUE SEA EMPLEADO (rol_id = 2)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 2) {
    header("Location: ../login/login.php");
    exit();
}

$empleado = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Empleado - RX-7</title>

<style>
    body {
        background: #000;
        color: #fff;
        font-family: Arial;
        padding: 20px;
        text-align: center;
    }
    h1 {
        color: #FF6A00;
        font-size: 32px;
    }
    .menu {
        max-width: 500px;
        margin: auto;
        margin-top: 25px;
        background: #111;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 15px #FF6A00;
    }
    .menu a {
        display: block;
        background: #FF6A00;
        color: #000;
        font-weight: bold;
        padding: 12px;
        border-radius: 8px;
        margin: 10px 0;
        text-decoration: none;
    }
    .menu a:hover {
        background: #ff8c33;
    }
</style>
</head>

<body>

<h1>Bienvenido, <?= htmlspecialchars($empleado['nombre']) ?></h1>

<div class="menu">

    <a href="mapa_interactivo/mapa_interactivo.php">Mapa Interactivo</a>

    <a href="registrar_entrada.php">Registrar Entrada</a>

    <a href="registrar_salida.php">Registrar Salida</a>

    <a href="gestion_clientes/gestion_clientes.php">Gestión de Clientes</a>

    <a href="gestion_suscripciones/gestion_suscripciones.php">Gestión de Suscripciones</a>

    <a href="gestion_cierre/cierre_caja.php">Cierre de Caja</a>

    <a href="../login/logout.php">Cerrar Sesión</a>

</div>

</body>
</html>
