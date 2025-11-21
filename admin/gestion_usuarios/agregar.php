<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

$mensaje = "";

// --- Cargar roles con MYSQLI ---
$roles = [];
$query_roles = $conn->query("SELECT id, nombre FROM roles ORDER BY id ASC");

if ($query_roles) {
    while ($row = $query_roles->fetch_assoc()) {
        $roles[] = $row;
    }
} else {
    die("Error al cargar roles: " . $conn->error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];   // SIN HASH como lo pediste
    $rol_id = $_POST['rol_id'];

    if (!empty($nombre) && !empty($usuario) && !empty($password) && !empty($rol_id)) {

        // PREPARED STATEMENT
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, password, rol_id, activo) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("sssi", $nombre, $usuario, $password, $rol_id);

        if ($stmt->execute()) {
            header("Location: gestion_usuarios.php");
            exit();
        } else {
            $mensaje = "Error al agregar usuario: " . $conn->error;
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
    <title>Agregar Usuario - RX-7</title>

    <style>
        body { background:#000; color:#fff; font-family:Arial; padding:20px; }
        h1 { text-align:center; color:#FF6A00; margin-bottom:20px; }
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
    </style>
</head>

<body>

<h1>Agregar Usuario</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label>Nombre Completo:</label>
    <input type="text" name="nombre" required>

    <label>Usuario (login):</label>
    <input type="text" name="usuario" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <label>Rol:</label>
    <select name="rol_id" required>
        <option value="">-- Seleccione --</option>
        <?php foreach($roles as $r): ?>
            <option value="<?= $r['id'] ?>"><?= ucfirst($r['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Agregar Usuario</button>

</form>

<a href="gestion_usuarios.php">Volver</a>

</body>
</html>
