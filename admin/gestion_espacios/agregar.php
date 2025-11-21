<?php
session_start();

// VALIDAR ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // MYSQLI

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre']);
    $tipo_vehiculo = $_POST['tipo_vehiculo'];
    $estado = $_POST['estado'];

    if ($nombre !== "" && $tipo_vehiculo !== "" && $estado !== "") {

        $sql = "INSERT INTO espacios (nombre, tipo_vehiculo, estado) 
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $tipo_vehiculo, $estado);

        if ($stmt->execute()) {
            header("Location: gestion_espacios.php");
            exit();
        } else {
            $mensaje = "Error al insertar: " . $conn->error;
        }

    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Agregar Espacio - RX-7</title>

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
            text-shadow: 0 0 12px #FF6A00;
        }

        .card {
            width: 420px;
            margin: auto;
            padding: 25px;
            background: #111;
            border-radius: 12px;
            box-shadow: 0 0 15px #FF6A00;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background: #222;
            color: #fff;
            margin-top: 10px;
        }

        button {
            width: 100%;
            background: #FF6A00;
            color: #000;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #ff8c33;
        }

        a {
            color: #FF6A00;
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
        }
    </style>

</head>

<body>

    <h1>Agregar Espacio</h1>

    <?php if ($mensaje): ?>
        <p style="color:#ff4444; font-weight:bold;"><?= $mensaje ?></p>
    <?php endif; ?>

    <div class="card">
        <form method="POST">

            <label>Nombre del Espacio:</label>
            <input type="text" name="nombre" required>

            <label>Tipo de Vehículo:</label>
            <select name="tipo_vehiculo" required>
                <option value="">-- Seleccione --</option>
                <option value="carro">Carro</option>
                <option value="moto">Moto</option>
            </select>

            <label>Estado:</label>
            <select name="estado" required>
                <option value="">-- Seleccione --</option>
                <option value="disponible">Disponible</option>
                <option value="ocupado">Ocupado</option>
                <option value="reservado">Reservado</option>
            </select>

            <button type="submit">Agregar Espacio</button>
        </form>
    </div>

    <a href="gestion_espacios.php">Volver</a>

</body>

</html>
