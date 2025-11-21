<?php
session_start();

// Solo empleados
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // PDO

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cedula     = $_POST['cedula'];
    $telefono   = $_POST['telefono'];
    $nombre     = $_POST['nombre'];
    $correo     = $_POST['correo'];
    $direccion  = $_POST['direccion'];

    if ($cedula && $telefono && $nombre && $correo && $direccion) {

        try {
            $sql = "INSERT INTO clientes (cedula, telefono, nombre, correo, direccion)
                    VALUES (:cedula, :telefono, :nombre, :correo, :direccion)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':cedula'    => $cedula,
                ':telefono'  => $telefono,
                ':nombre'    => $nombre,
                ':correo'    => $correo,
                ':direccion' => $direccion
            ]);

            header("Location: gestion_clientes.php");
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al agregar cliente: " . $e->getMessage();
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
    <title>Agregar Cliente - RX-7</title>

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
    </style>
</head>
<body>

<h1>Agregar Cliente</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label for="cedula">Cédula:</label>
    <input type="text" id="cedula" name="cedula" maxlength="10" required>

    <label for="telefono">Teléfono:</label>
    <input type="text" id="telefono" name="telefono" maxlength="10" required>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" maxlength="50" required>

    <label for="correo">Correo:</label>
    <input type="email" id="correo" name="correo" maxlength="50" required>

    <label for="direccion">Dirección:</label>
    <input type="text" id="direccion" name="direccion" maxlength="100" required>

    <button type="submit">Agregar Cliente</button>
</form>

<a href="gestion_clientes.php">Volver a la lista</a>

</body>
</html>
