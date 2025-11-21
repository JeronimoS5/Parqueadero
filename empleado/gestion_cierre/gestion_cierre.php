<?php
session_start();

// Solo empleados
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // PDO

try {
    $sql = "SELECT c.id, c.fec_cie, c.tot_cie, u.nombre AS responsable
            FROM cierre_caja c
            INNER JOIN usuarios u ON c.usuario_id = u.id
            ORDER BY c.fec_cie DESC";

    $stmt = $conn->query($sql);
    $cierres = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al cargar cierres: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cierres - RX-7</title>

    <style>
        body {
            background:#000;
            color:#fff;
            font-family:Arial;
            margin:0;
            padding:20px;
        }
        h1 {
            text-align:center;
            color:#FF6A00;
            margin-bottom:20px;
        }
        table {
            width:100%;
            border-collapse:collapse;
            background:#111;
            box-shadow:0 0 10px #FF6A00;
            border-radius:8px;
            overflow:hidden;
        }
        th, td {
            padding:12px;
            border-bottom:1px solid #333;
        }
        th {
            background:#FF6A00;
            color:#000;
        }
        tr:hover {
            background:#222;
        }
        .button {
            background:#FF6A00;
            color:#000;
            padding:8px 15px;
            text-decoration:none;
            border-radius:6px;
            font-weight:bold;
        }
        .button:hover {
            background:#ff8c33;
        }
        .top-bar {
            display:flex;
            justify-content:space-between;
            margin-bottom:15px;
        }
        .total {
            color:#FF6A00;
            font-weight:bold;
        }
    </style>

</head>
<body>

<h1>Historial de Cierres de Caja</h1>

<div class="top-bar">
    <a href="../empleado_index.php" class="button">Volver</a>
    <a href="cierre_caja.php" class="button">Nuevo Cierre</a>
</div>

<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Total del Día</th>
            <th>Responsable</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($cierres as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['fec_cie']) ?></td>
            <td class="total">$<?= number_format($row['tot_cie'], 0) ?></td>
            <td><?= htmlspecialchars($row['responsable']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</body>
</html>
