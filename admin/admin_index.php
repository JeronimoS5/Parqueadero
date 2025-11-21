<?php
session_start();

// Validar que esté logueado como administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../login/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - RX-7</title>

    <style>
        body {
            margin: 0; background: #000; font-family: Arial, sans-serif; color: #fff;
            display: flex; flex-direction: column; min-height: 100vh;
        }
        header {
            background: #FF6A00; padding: 1rem 2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.5);
            display: flex; justify-content: space-between; align-items: center;
        }
        header h1 { margin: 0; font-size: 1.6rem; }
        header span { font-weight: bold; margin-right: 15px; }
        header a {
            color: #fff; text-decoration: none; font-weight: bold; background: #000;
            padding: 0.5rem 1rem; border-radius: 8px;
        }
        main {
            flex: 1; display: flex; flex-wrap: wrap; justify-content: center;
            gap: 2rem; padding: 2rem; background: #111;
        }
        .card {
            background: #fff; color: #000; width: 250px; border-radius: 15px;
            box-shadow: 0 0 15px rgba(255,106,0,0.6); padding: 1.5rem;
            display: flex; flex-direction: column; align-items: center;
            cursor: pointer; text-align: center; transition: 0.3s;
        }
        .card:hover { transform: translateY(-10px); box-shadow: 0 0 25px rgba(255,106,0,0.9); }
        .card img { width: 55px; margin-bottom: 15px; }
    </style>
</head>

<body>

<header>
    <h1>Panel Administrador - RX-7</h1>

    <div>
        <span><?= htmlspecialchars($usuario['nombre']) ?></span>
        <a href="../login/logout.php">Cerrar sesión</a>
    </div>
</header>

<main>

    <!-- Ruta corregida -->
    <div class="card" onclick="location.href='gestion_usuarios/gestion_usuarios.php'">
        <img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png">
        <h3>Gestión de Usuarios</h3>
        <p>Crear, editar y eliminar usuarios del sistema.</p>
    </div>

    <!-- Ruta corregida -->
    <div class="card" onclick="location.href='gestion_tarifas/gestion_tarifas.php'">
        <img src="https://cdn-icons-png.flaticon.com/512/1170/1170576.png">
        <h3>Gestión de Tarifas</h3>
        <p>Configurar y modificar tarifas del parqueadero.</p>
    </div>

    <!-- Ruta corregida -->
    <div class="card" onclick="location.href='gestion_reportes/reportes.php'">
        <img src="https://cdn-icons-png.flaticon.com/512/845/845646.png">
        <h3>Reportes</h3>
        <p>Visualizar estadísticas y cierres de caja.</p>
    </div>

    <!-- Ruta corregida -->
    <div class="card" onclick="location.href='gestion_espacios/gestion_espacios.php'">
        <img src="https://cdn-icons-png.flaticon.com/512/2583/2583200.png">
        <h3>Gestión de Espacios</h3>
        <p>Controlar la disponibilidad de espacios.</p>
    </div>

</main>

</body>
</html>
