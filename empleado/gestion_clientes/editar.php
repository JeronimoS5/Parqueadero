<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // PDO

$mensaje = '';
$cedula = $_GET['ced'] ?? '';

if (!$cedula) {
    header("Location: gestion_clientes.php");
    exit();
}

// Obtener datos actuales
try {
    $sql = "SELECT * FROM clientes WHERE cedula = :cedula";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':cedula' => $cedula]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
        header("Location: gestion_clientes.php");
        exit();
    }
} catch (PDOException $e) {
    die("Error cargando cliente: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $telefono  = $_POST['telefono'];
    $nombre    = $_POST['nombre'];
    $correo    = $_POST['correo'];
    $direccion = $_POST['direccion'];

    if ($telefono && $nombre && $correo && $direccion) {

        try {
            $sqlUpdate = "UPDATE clientes SET telefono = :telefono,
                                             nombre = :nombre,
                                             correo = :correo,
                                             direccion = :direccion
                          WHERE cedula = :cedula";

            $stmtUpdate = $conn->prepare($sqlUpdate);
            $stmtUpdate->execute([
                ':telefono'  => $telefono,
                ':nombre'    => $nombre,
                ':correo'    => $correo,
                ':direccion' => $direccion,
                ':cedula'    => $cedula
            ]);

            header("Location: gestion_clientes.php");
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al actualizar: " . $e->getMessage();
        }

    } else {
        $mensaje = "Complete todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - RX-7</title>

    <style>
        body {background:#000;color:#fff;font-family:Arial;padding:20px;}
        h1 {color:#FF6A00;text-align:center;margin-bottom:20px;}
        form {max-width:400px;margin:auto;background:#111;padding:20px;border-radius:12px;box-shadow:0 0 15px #FF6A00;}
        label {display:block;margin:12px 0 6px;font-weight:bold;}
        input {width:100%;padding:8px;border-radius:8px;border:none;margin-bottom:10px;}
        button {background:#FF6A00;border:none;padding:10px;color:#000;font-weight:bold;border-radius:8px;width:100%;cursor:pointer;}
        button:hover {background:#ff8c33;}
        .mensaje {text-align:center;color:#ff5c33;margin-bottom:10px;font-weight:bold;}
        a {display:block;text-align:center;margin-top:15px;color:#FF6A00;text-decoration:none;font-weight:bold;}
        a:hover {color:#ff8c33;}
        input[readonly] {background:#333;}
    </style>
</head>
<body>

<h1>Editar Cliente</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label>Cédula:</label>
    <input type="text" value="<?= htmlspecialchars($cliente['cedula']) ?>" readonly>

    <label>Teléfono:</label>
    <input type="text" name="telefono" maxlength="10"
           value="<?= htmlspecialchars($cliente['telefono']) ?>" required>

    <label>Nombre:</label>
    <input type="text" name="nombre" maxlength="50"
           value="<?= htmlspecialchars($cliente['nombre']) ?>" required>

    <label>Correo:</label>
    <input type="email" name="correo" maxlength="50"
           value="<?= htmlspecialchars($cliente['correo']) ?>" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" maxlength="100"
           value="<?= htmlspecialchars($cliente['direccion']) ?>" required>

    <button type="submit">Guardar Cambios</button>
</form>

<a href="gestion_clientes.php">Volver</a>

</body>
</html>
