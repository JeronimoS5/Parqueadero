<?php
session_start();

// Solo administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

// --- Obtener ID ---
$id = $_GET['id'] ?? '';
if (!$id) {
    header("Location: gestion_usuarios.php");
    exit();
}

$mensaje = "";

// ======== OBTENER USUARIO =============
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$usuario = $res->fetch_assoc();

if (!$usuario) {
    header("Location: gestion_usuarios.php");
    exit();
}

// ======== OBTENER ROLES ============
$roles = [];
$query_roles = $conn->query("SELECT id, nombre FROM roles ORDER BY id ASC");

while ($r = $query_roles->fetch_assoc()) {
    $roles[] = $r;
}


// ======== ACTUALIZAR USUARIO ============
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $user = $_POST['usuario'];
    $rol_id = $_POST['rol_id'];
    $activo = $_POST['activo'];

    if (!empty($nombre) && !empty($user) && !empty($rol_id)) {

        $stmt2 = $conn->prepare("
            UPDATE usuarios 
            SET nombre=?, usuario=?, rol_id=?, activo=? 
            WHERE id=?
        ");

        $stmt2->bind_param("ssiii", $nombre, $user, $rol_id, $activo, $id);

        if ($stmt2->execute()) {
            header("Location: gestion_usuarios.php");
            exit();
        } else {
            $mensaje = "Error al actualizar usuario: " . $conn->error;
        }

    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - RX-7</title>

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
        input[readonly] { background:#333; }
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

<h1>Editar Usuario</h1>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST">

    <label>ID Usuario:</label>
    <input type="text" value="<?= $usuario['id'] ?>" readonly>

    <label>Nombre completo:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>

    <label>Usuario (login):</label>
    <input type="text" name="usuario" value="<?= htmlspecialchars($usuario['usuario']) ?>" required>

    <label>Rol:</label>
    <select name="rol_id" required>
        <option value="">-- seleccione --</option>
        <?php foreach ($roles as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $r['id'] == $usuario['rol_id'] ? 'selected' : '' ?>>
                <?= ucfirst($r['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Activo:</label>
    <select name="activo">
        <option value="1" <?= $usuario['activo'] ? 'selected' : '' ?>>Activo</option>
        <option value="0" <?= !$usuario['activo'] ? 'selected' : '' ?>>Inactivo</option>
    </select>

    <button type="submit">Actualizar</button>
</form>

<a href="gestion_usuarios.php">Volver</a>

</body>
</html>
