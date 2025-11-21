<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

if (!isset($_GET['ced'])) {
    echo "Error: Cédula no recibida";
    exit();
}

$cedula = $_GET['ced'];

require_once '../../conexion.php'; // Conexión PDO

try {
    // Eliminar cliente según tu tabla real
    $sql = "DELETE FROM clientes WHERE cedula = :cedula";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':cedula' => $cedula]);

    header("Location: gestion_clientes.php?mensaje=cliente_eliminado");
    exit();

} catch (PDOException $e) {
    echo "Error al eliminar: " . $e->getMessage();
    exit();
}
?>
