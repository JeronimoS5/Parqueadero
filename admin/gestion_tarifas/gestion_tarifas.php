<?php
session_start();

// VALIDAR ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // <-- MYSQLi

// CONSULTA CORRECTA MYSQLi
$sql = "SELECT * FROM tarifas ORDER BY id ASC";
$result = $conn->query($sql);

$tarifas = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tarifas[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Tarifas - RX-7</title>

    <style>
        body {
            background: #000;
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #FF6A00;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #111;
            box-shadow: 0 0 10px #FF6A00;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #333;
            text-align: left;
        }
        th {
            background: #FF6A00;
            color: #000;
        }
        tr:hover {
            background: #222;
        }
        a.button {
            background: #FF6A00;
            color: #000;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 0 8px #FF6A00;
        }
        a.button:hover {
            background: #ff8c33;
        }
        .actions a {
            margin-right: 8px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h1>Gestión de Tarifas</h1>

<div class="top-bar">
    <a href="../admin_index.php" class="button">Volver</a>
    <a href="agregar.php" class="button">Agregar Tarifa</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Precio</th>
            <th>Modalidad</th>
            <th>Tipo Vehículo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($tarifas as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td>$ <?= number_format($row['valor'], 2) ?></td>
            <td><?= ucfirst(htmlspecialchars($row['modalidad'])) ?></td>
            <td><?= ucfirst(htmlspecialchars($row['tipo_vehiculo'])) ?></td>

            <td class="actions">
                <a href="editar.php?id=<?= $row['id'] ?>" class="button">Editar</a>

                <a href="eliminar.php?id=<?= $row['id'] ?>"
                    class="button"
                    onclick="return confirm('¿Seguro que deseas eliminar esta tarifa?');">
                    Eliminar
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</body>
</html>
