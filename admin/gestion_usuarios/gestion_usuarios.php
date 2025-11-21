<?php
session_start();

// Solo administradores
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // CONEXIÓN MYSQLI

// ===== CARGAR USUARIOS =====
$sql = "
    SELECT u.id, u.nombre, u.usuario, u.activo, r.nombre AS rol
    FROM usuarios u
    INNER JOIN roles r ON u.rol_id = r.id
    ORDER BY u.id ASC
";

$result = $conn->query($sql);
$usuarios = [];

if ($result && $result->num_rows > 0) {
    while ($fila = $result->fetch_assoc()) {
        $usuarios[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - RX-7</title>

    <style>
        body {
            background:#000;
            color:#fff;
            font-family:Arial;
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
        a.button {
            background:#FF6A00;
            color:#000;
            padding:8px 15px;
            border-radius:6px;
            text-decoration:none;
            font-weight:bold;
        }
        a.button:hover {
            background:#ff8c33;
        }
        .actions a {
            margin-right:8px;
        }
        .top-bar {
            display:flex;
            justify-content:space-between;
            margin-bottom:15px;
        }
        .estado-activo { color:#4CAF50; font-weight:bold; }
        .estado-inactivo { color:#E53935; font-weight:bold; }
    </style>
</head>

<body>

<h1>Gestión de Usuarios</h1>

<div class="top-bar">
    <a href="../admin_index.php" class="button">Volver</a>
    <a href="agregar.php" class="button">Agregar Usuario</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($usuarios as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['usuario']) ?></td>
            <td><?= ucfirst($row['rol']) ?></td>

            <td>
                <?php if ($row['activo']): ?>
                    <span class="estado-activo">Activo</span>
                <?php else: ?>
                    <span class="estado-inactivo">Inactivo</span>
                <?php endif; ?>
            </td>

            <td class="actions">
                <a href="editar.php?id=<?= $row['id'] ?>" class="button">Editar</a>
                <a href="eliminar.php?id=<?= $row['id'] ?>" class="button"
                   onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">
                    Eliminar
                </a>
            </td>

        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</body>
</html>
