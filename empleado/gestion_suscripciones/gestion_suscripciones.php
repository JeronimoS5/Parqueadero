<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

try {
    // Nombres REALES de tu BD
    $sql = "SELECT * FROM suscripciones ORDER BY id_suscripcion";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $suscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al cargar suscripciones: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Suscripciones - RX-7</title>

    <style>
        body { background:#000; color:#fff; font-family:Arial; padding:20px; }
        h1 { color:#FF6A00; text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; background:#111; 
                box-shadow:0 0 10px #FF6A00; border-radius:8px; overflow:hidden; }
        th, td { padding:12px; border-bottom:1px solid #333; }
        th { background:#FF6A00; color:#000; }
        tr:hover { background:#222; }
        a.button { background:#FF6A00; color:#000; padding:8px 15px; border-radius:6px;
                   text-decoration:none; font-weight:bold; box-shadow:0 0 8px #FF6A00; }
        a.button:hover { background:#ff8c33; }
        .top-bar { display:flex; justify-content:space-between; margin-bottom:15px; }
        .actions a { margin-right:8px; }
    </style>
</head>
<body>

<h1>Gestión de Suscripciones</h1>

<div class="top-bar">
    <a href="../empleado_index.php" class="button">Volver</a>
    <a href="agregar.php" class="button">Nueva Suscripción</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Placa</th>
            <th>Valor</th>
            <th>Tipo Veh.</th>
            <th>Modelo</th>
            <th>Tarifa</th>
            <th>Espacio</th>
            <th>Cliente</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($suscripciones as $row): ?>
            <tr>
                <td><?= $row['id_suscripcion'] ?></td>
                <td><?= $row['fecha_inicio'] ?></td>
                <td><?= $row['fecha_fin'] ?></td>
                <td><?= $row['placa'] ?></td>
                <td><?= $row['valor_pagado'] ?></td>
                <td><?= $row['tipo_vehiculo'] ?></td>
                <td><?= $row['modelo_vehiculo'] ?></td>
                <td><?= $row['id_tarifa'] ?></td>
                <td><?= $row['id_espacio'] ?></td>
                <td><?= $row['cedula'] ?></td>

                <td class="actions">
                    <a href="editar.php?id=<?= $row['id_suscripcion'] ?>" class="button">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id_suscripcion'] ?>"
                       class="button"
                       onclick="return confirm('¿Eliminar suscripción?')">
                       Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
