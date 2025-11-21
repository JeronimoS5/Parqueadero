<?php
session_start();

// VALIDAR ADMINISTRADOR
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // MYSQLI

// Cargar espacios
$sql = "SELECT * FROM espacios ORDER BY id ASC";
$result = $conn->query($sql);

$espacios = [];

if ($result && $result->num_rows > 0) {
    while ($fila = $result->fetch_assoc()) {
        $espacios[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Espacios - RX-7</title>

    <style>
        body {
            background: #000;
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #FF6A00;
            text-align: center;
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
            transition: background 0.3s;
        }
        a.button:hover {
            background: #ff8c33;
            color: #000;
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

    <h1>Gestión de Espacios</h1>

    <div class="top-bar">
        <a href="../admin_index.php" class="button">Volver</a>
        <a href="agregar.php" class="button">Agregar Espacio</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo Vehículo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($espacios as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= ucfirst(htmlspecialchars($row['tipo_vehiculo'])) ?></td>
                <td><?= ucfirst(htmlspecialchars($row['estado'])) ?></td>

                <td class="actions">
                    <a href="editar.php?id=<?= $row['id'] ?>" class="button">Editar</a>

                    <a href="eliminar.php?id=<?= $row['id'] ?>"
                       class="button"
                       onclick="return confirm('¿Seguro que quieres eliminar este espacio?')">
                        Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
