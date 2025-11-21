<?php
session_start();

// VALIDAR ADMIN (rol_id = 1)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // PDO

$mensaje = '';
$id = $_GET['id'] ?? '';

if (!$id) {
    header("Location: gestion_espacios.php");
    exit();
}

// ---------------------------------
// OBTENER DATOS DEL ESPACIO
// ---------------------------------
try {
    $sql = "SELECT * FROM espacios WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);
    $espacio = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$espacio) {
        header("Location: gestion_espacios.php");
        exit();
    }

} catch (PDOException $e) {
    die("Error al consultar: " . $e->getMessage());
}


// ---------------------------------
// ACTUALIZACIÓN
// ---------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estado = $_POST['estado'];

    if ($estado) {
        try {
            $sql_update = "UPDATE espacios 
                           SET estado = :estado 
                           WHERE id = :id";

            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->execute([
                ':estado' => $estado,
                ':id' => $id
            ]);

            header("Location: gestion_espacios.php");
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al actualizar: " . $e->getMessage();
        }
    } else {
        $mensaje = "Debe seleccionar un estado válido.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Espacio - RX-7</title>

    <style>
        body {
            background: #000;
            color: #fff;
            font-family: Arial;
            padding: 20px;
        }
        h1 {
            color: #FF6A00;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            max-width: 400px;
            margin: auto;
            background: #111;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 15px #FF6A00;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-top: 5px;
            margin-bottom: 15px;
            background: #222;
            color: #fff;
        }
        input[readonly] {
            background: #333;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #FF6A00;
            color: #000;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #ff8c33;
        }
        .mensaje {
            text-align: center;
            color: #ff5c33;
            font-weight: bold;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #FF6A00;
            text-decoration: none;
        }
        a:hover {
            color: #ff8c33;
        }
    </style>
</head>

<body>

<h1>Editar Espacio <?= htmlspecialchars($espacio['nombre']) ?></h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label>ID Espacio:</label>
    <input type="text" value="<?= $espacio['id'] ?>" readonly>

    <label>Nombre del Espacio:</label>
    <input type="text" value="<?= htmlspecialchars($espacio['nombre']) ?>" readonly>

    <label>Tipo de Vehículo:</label>
    <input type="text" value="<?= htmlspecialchars(ucfirst($espacio['tipo_vehiculo'])) ?>" readonly>

    <label for="estado">Estado:</label>
    <select name="estado" id="estado" required>
        <option value="disponible" <?= $espacio['estado'] === 'disponible' ? 'selected' : '' ?>>Disponible</option>
        <option value="ocupado" <?= $espacio['estado'] === 'ocupado' ? 'selected' : '' ?>>Ocupado</option>
        <option value="reservado" <?= $espacio['estado'] === 'reservado' ? 'selected' : '' ?>>Reservado</option>
    </select>

    <button type="submit">Actualizar</button>

</form>

<a href="gestion_espacios.php">Volver</a>

</body>
</html>
