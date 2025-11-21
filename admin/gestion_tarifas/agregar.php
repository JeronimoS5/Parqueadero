<?php
session_start();

// Validación del rol correcto (rol_id = 1 → administrador)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // MYSQLI

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tipo_vehiculo = $_POST['tipo_vehiculo'];
    $modalidad = $_POST['modalidad'];
    $valor = $_POST['valor'];

    if ($tipo_vehiculo && $modalidad && $valor) {

        // INSERT EN MYSQLI (FUNCIONA)
        $sql = "INSERT INTO tarifas (tipo_vehiculo, modalidad, valor) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssd", $tipo_vehiculo, $modalidad, $valor);

        if ($stmt->execute()) {
            header("Location: gestion_tarifas.php");
            exit();
        } else {
            $mensaje = "Error al agregar tarifa: " . $stmt->error;
        }

    } else {
        $mensaje = "Por favor complete todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Agregar Tarifa - RX-7</title>

    <style>
        body {
            background: #000;
            color: #fff;
            font-family: Arial;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #FF6A00;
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
            margin-top: 12px;
            display: block;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-top: 5px;
            margin-bottom: 15px;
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
        a {
            color: #FF6A00;
            text-align: center;
            display: block;
            margin-top: 20px;
            text-decoration: none;
        }
        .mensaje {
            text-align: center;
            color: #ff5c33;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<h1>Agregar Tarifa</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label for="valor">Precio:</label>
    <input type="number" step="0.01" name="valor" id="valor" required>

    <label for="modalidad">Tipo de Tarifa:</label>
    <select name="modalidad" id="modalidad" required>
        <option value="">-- Seleccione --</option>
        <option value="hora">Hora</option>
        <option value="dia">Día</option>
        <option value="mensual">Mensual</option>
    </select>

    <label for="tipo_vehiculo">Tipo de Vehículo:</label>
    <select name="tipo_vehiculo" id="tipo_vehiculo" required>
        <option value="">-- Seleccione --</option>
        <option value="carro">Carro</option>
        <option value="moto">Moto</option>
    </select>

    <button type="submit">Agregar Tarifa</button>

</form>

<a href="gestion_tarifas.php">Volver a la lista</a>

</body>
</html>
