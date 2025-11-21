<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Error: ID no recibido";
    exit();
}

$id_sus = $_GET['id'];

require_once '../../conexion.php';

try {
    // Nombre REAL de la tabla y PK
    $sql = "DELETE FROM suscripciones WHERE id_suscripcion = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id_sus]);

    header("Location: gestion_suscripciones.php?mensaje=suscripcion_eliminada");
    exit();

} catch (PDOException $e) {
    echo "Error al eliminar: " . $e->getMessage();
    exit();
}
?>
