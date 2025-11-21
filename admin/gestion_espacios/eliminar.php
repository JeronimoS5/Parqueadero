<?php
session_start();

// VALIDAR ADMIN (rol_id = 1)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

// VALIDAR ID RECIBIDO
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Error: No se recibió el ID del espacio";
    exit();
}

$id = $_GET['id'];

require_once '../../conexion.php'; // MYSQLI

// ELIMINAR ESPACIO
$sql = "DELETE FROM espacios WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error en prepare(): " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: gestion_espacios.php?mensaje=espacio_eliminado");
    exit();
} else {
    echo "Error al eliminar espacio: " . $stmt->error;
    exit();
}
?>
