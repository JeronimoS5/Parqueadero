<?php
session_start();

// VALIDAR QUE SEA ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // Debe ser PDO

$mensaje = '';
$id = $_GET['id'] ?? '';

if (!$id) {
    header("Location: gestion_tarifas.php");
    exit();
}

// =========================
// OBTENER TARIFA
// =========================
try {
    $sql = "SELECT * FROM tarifas WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);

    $tarifa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tarifa) {
        header("Location: gestion_tarifas.php");
        exit();
    }

} catch (PDOException $e) {
    die("Error al cargar tarifa: " . $e->getMessage());
}


// =========================
// ACTUALIZAR TARIFA
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $valor         = $_POST['valor'];
    $modalidad     = $_POST['modalidad'];
    $tipo_vehiculo = $_POST['tipo_vehiculo'];

    if ($valor && $modalidad && $tipo_vehiculo) {

        try {
            $sql_update = "UPDATE tarifas 
                           SET valor = :valor, modalidad = :modalidad, tipo_vehiculo = :tipo_vehiculo
                           WHERE id = :id";

            $stmt_up = $conn->prepare($sql_update);
            $stmt_up->execute([
                ':valor'         => $valor,
                ':modalidad'     => $modalidad,
                ':tipo_vehiculo' => $tipo_vehiculo,
                ':id'            => $id
            ]);

            header("Location: gestion_tarifas.php");
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al actualizar: " . $e->getMessage();
        }

    } else {
        $mensaje = "Por favor complete todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarifa - RX-7</title>

    <style>
        body { background:#000; color:#fff; font-family:Arial; padding:20px; }
        h1 { text-align:center; color:#FF6A00; }
        form {
            max-width:400px; margin:auto; background:#111; padding:20px;
            border-radius:12px; box-shadow:0 0 15px #FF6A00;
        }
        label { display:block; margin-top:12px; font-weight:bold; }
        input, select {
            width:100%; padding:10px; border-radius:8px; border:none;
            margin-top:5px; margin-bottom:15px; background:#222; color:#fff;
        }
        button {
            width:100%; padding:10px; background:#FF6A00; color:#000;
            font-weight:bold; border:none; border-radius:8px; cursor:pointer;
        }
        button:hover { background:#ff8c33; }
        a { display:block; text-align:center; color:#FF6A00; margin-top:20px; text-decoration:none; }
        .mensaje { text-align:center; color:#ff5c33; margin-bottom:10px; }
        input[readonly] { background:#333; }
    </style>
</head>

<body>

<h1>Editar Tarifa</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label>ID Tarifa:</label>
    <input type="text" value="<?= $tarifa['id'] ?>" readonly>

    <label for="valor">Precio:</label>
    <input type="number" step="0.01" id="valor" name="valor"
           value="<?= htmlspecialchars($tarifa['valor']) ?>" required>

    <label for="modalidad">Tipo de Tarifa:</label>
    <select id="modalidad" name="modalidad" required>
        <option value="hora"    <?= $tarifa['modalidad'] === 'hora' ? 'selected' : '' ?>>Hora</option>
        <option value="dia"     <?= $tarifa['modalidad'] === 'dia' ? 'selected' : '' ?>>Día</option>
        <option value="mensual" <?= $tarifa['modalidad'] === 'mensual' ? 'selected' : '' ?>>Mensual</option>
    </select>

    <label for="tipo_vehiculo">Tipo de Vehículo:</label>
    <select id="tipo_vehiculo" name="tipo_vehiculo" required>
        <option value="carro" <?= $tarifa['tipo_vehiculo'] === 'carro' ? 'selected' : '' ?>>Carro</option>
        <option value="moto"  <?= $tarifa['tipo_vehiculo'] === 'moto' ? 'selected' : '' ?>>Moto</option>
    </select>

    <button type="submit">Actualizar Tarifa</button>
</form>

<a href="gestion_tarifas.php">Volver</a>

</body>
</html>
