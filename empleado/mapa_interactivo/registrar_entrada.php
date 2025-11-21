<?php
session_start();
require_once '../../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $placa = substr(strtoupper($_POST['placa']), 0, 6);
    $id_esp = $_POST['id_esp'];
    $ced_usu = $_SESSION['usuario']['ced_usu'];
    $id_tar = $_POST['id_tar'];

    // Validar tarifa
    $stmt_tar = $conn->prepare("SELECT id_tar FROM Tarifa WHERE id_tar = ?");
    $stmt_tar->bind_param("s", $id_tar);
    $stmt_tar->execute();
    if (!$stmt_tar->get_result()->num_rows) {
        die("Tarifa inválida");
    }

    // Insertar registro (SIN suscripcion_Activa porque NO existe en la BD)
    $stmt = $conn->prepare("
        INSERT INTO registro_parqueo 
        (placa, fec_ent, hor_ent, ced_usu, id_tar, id_esp)
        VALUES (?, CURDATE(), CURTIME(), ?, ?, ?)
    ");

    $stmt->bind_param('ssssi', 
        $placa,
        $ced_usu,
        $id_tar,
        $id_esp
    );

    if($stmt->execute()) {
        $conn->query("UPDATE espacio_parqueo SET est_esp = 'ocupado' WHERE id_esp = '$id_esp'");
        header("Location: mapa_interactivo.php?success=entrada");
    } else {
        echo "Error: ".$stmt->error;
    }

    exit();
}
?>
