<?php
require_once '../../conexion.php';

$tipo = $_GET['tipo'] ?? 'carro';
$tipo = $conn->real_escape_string($tipo);

$result = $conn->query("
    SELECT *, 
    UPPER(tip_veh) as tipo_vehiculo 
    FROM Tarifa 
    WHERE tip_veh = '$tipo'
");

$tarifas = [];
while($row = $result->fetch_assoc()) {
    $tarifas[] = [
        'id_tar' => $row['id_tar'],
        'tip_tar' => $row['tip_tar'],
        'prec_tar' => number_format($row['prec_tar'], 2),
        'tipo_vehiculo' => $row['tipo_vehiculo']
    ];
}

header('Content-Type: application/json');
echo json_encode($tarifas);
?>