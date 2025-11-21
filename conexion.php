<?php
$host = "192.168.14.14";
$user = "ubuntu";
$pass = "ubuntu";
$db = "parqueadero";

$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>