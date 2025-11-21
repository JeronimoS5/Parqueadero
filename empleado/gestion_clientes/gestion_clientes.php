<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

// Consulta correcta según tu base de datos real
$sql = "SELECT cedula, nombre, telefono, correo, direccion FROM clientes ORDER BY nombre ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Clientes - RX-7</title>

    <style>
        body {background:#000;color:#fff;font-family:Arial;margin:0;padding:20px;}
        h1 {color:#FF6A00;text-align:center;margin-bottom:20px;}
        table {width:100%;border-collapse:collapse;background:#111;box-shadow:0 0 10px #FF6A00;border-radius:8px;overflow:hidden;}
        th, td {padding:12px;border-bottom:1px solid #333;text-align:left;}
        th {background:#FF6A00;color:#000;}
        tr:hover {background:#222;}
        a.button {background:#FF6A00;color:#000;padding:8px 15px;border-radius:6px;text-decoration:none;
                  font-weight:bold;box-shadow:0 0 8px #FF6A00;transition:0.3s;}
        a.button:hover {background:#ff8c33;box-shadow:0 0 15px #ff8c33;}
        .actions a {margin-right:8px;}
        .top-bar {display:flex;justify-content:space-between;margin-bottom:15px;}
    </style>
</head>
<body>

<h1>Gestión de Clientes</h1>

<div class="top-bar">
    <a href="../empleado_index.php" class="button">Volver</a>
    <a href="agregar.php" class="button">Nuevo Cliente</a>
</div>

<table>
    <thead>
        <tr>
            <th>Cédula</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($clientes as $cli): ?>
        <tr>
            <td><?= htmlspecialchars($cli['cedula']) ?></td>
            <td><?= htmlspecialchars($cli['nombre']) ?></td>
            <td><?= htmlspecialchars($cli['telefono']) ?></td>
            <td><?= htmlspecialchars($cli['correo']) ?></td>
            <td><?= htmlspecialchars($cli['direccion']) ?></td>

            <td class="actions">
                <a href="editar.php?ced=<?= urlencode($cli['cedula']) ?>" class="button">Editar</a>

                <a href="eliminar.php?ced=<?= urlencode($cli['cedula']) ?>"
                   class="button"
                   onclick="return confirm('¿Eliminar cliente?')">
                   Eliminar
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</body>
</html>
