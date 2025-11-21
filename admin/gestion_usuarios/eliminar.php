<?php
session_start();

// Validar que sea administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

// Validar que llegue el ID
if (!isset($_GET['id'])) {
    echo "Error: No se recibió el ID del usuario.";
    exit();
}

$id = intval($_GET['id']); // Seguridad

require_once '../../conexion.php'; // Conexión MySQLi

// ======== ELIMINAR USUARIO ============
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: gestion_usuarios.php?mensaje=usuario_eliminado");
    exit();
} else {
    echo "Error al eliminar usuario: " . $conn->error;
}
