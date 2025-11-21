<?php
session_start();

// VALIDAR QUE SEA ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';  // MYSQLI

// VALIDAR ID
$id = $_GET['id'] ?? '';

if (!$id || !is_numeric($id)) {
    header("Location: gestion_tarifas.php?error=id_invalido");
    exit();
}

// ==========================
// 1. VERIFICAR SI EXISTE
// ==========================
$check = $conn->prepare("SELECT id FROM tarifas WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    header("Location: gestion_tarifas.php?error=no_encontrado");
    exit();
}

// ==========================
// 2. ELIMINAR REGISTRO
// ==========================
$delete = $conn->prepare("DELETE FROM tarifas WHERE id = ?");
$delete->bind_param("i", $id);
$delete->execute();

// REDIRECCIÓN
header("Location: gestion_tarifas.php?mensaje=tarifa_eliminada");
exit();
?>
