<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Redirección según rol (usando rol_id real de MySQL)
if ($usuario['rol_id'] == 1) {
    header("Location: admin/admin_index.php");
    exit();
} elseif ($usuario['rol_id'] == 2) {
    header("Location: empleado/empleado_index.php");
    exit();
} else {
    echo "<h2>Acceso denegado. Rol no válido.</h2>";
    echo '<a href="login/login.php">Volver al login</a>';
    exit();
}
?>
