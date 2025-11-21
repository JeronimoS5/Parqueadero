<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

$mensaje = "";

// Obtener selects según tu BD real
try {
    $tarifas = $conn->query("SELECT id_tarifa FROM tarifas ORDER BY id_tarifa")->fetchAll(PDO::FETCH_ASSOC);
    $espacios = $conn->query("SELECT id_espacio FROM espacios ORDER BY id_espacio")->fetchAll(PDO::FETCH_ASSOC);
    $clientes = $conn->query("SELECT cedula, nombre FROM clientes ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error cargando datos: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fec_ini = $_POST['fec_ini_sus'];
    $fec_fin = $_POST['fec_fin_sus'];
    $placa   = $_POST['placa'];
    $val_pag = $_POST['val_pag'];
    $tip_veh = $_POST['tip_veh'];
    $mod_veh = $_POST['mod_veh'];
    $id_tar  = $_POST['id_tar'];
    $id_esp  = $_POST['id_esp'];
    $ced_cli = $_POST['ced_cli'];

    if ($fec_ini && $fec_fin && $placa && $val_pag && $tip_veh && $mod_veh && $id_tar && $id_esp && $ced_cli) {

        try {
            $sql = "INSERT INTO suscripciones 
                (fecha_inicio, fecha_fin, placa, valor_pagado, tipo_vehiculo, modelo_vehiculo, id_tarifa, id_espacio, cedula)
                VALUES (:fec_ini, :fec_fin, :placa, :val, :tipo, :modelo, :tarifa, :espacio, :cedula)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':fec_ini' => $fec_ini,
                ':fec_fin' => $fec_fin,
                ':placa'   => $placa,
                ':val'     => $val_pag,
                ':tipo'    => $tip_veh,
                ':modelo'  => $mod_veh,
                ':tarifa'  => $id_tar,
                ':espacio' => $id_esp,
                ':cedula'  => $ced_cli,
            ]);

            header("Location: gestion_suscripciones.php");
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al registrar: " . $e->getMessage();
        }

    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>

<label for="id_tar">Tarifa:</label>
<select name="id_tar" required>
    <option value="">-- Seleccione --</option>
    <?php foreach ($tarifas as $t): ?>
        <option value="<?= $t['id_tarifa'] ?>"><?= $t['id_tarifa'] ?></option>
    <?php endforeach; ?>
</select>

<label for="id_esp">Espacio:</label>
<select name="id_esp" required>
    <option value="">-- Seleccione --</option>
    <?php foreach ($espacios as $e): ?>
        <option value="<?= $e['id_espacio'] ?>"><?= $e['id_espacio'] ?></option>
    <?php endforeach; ?>
</select>

<label for="ced_cli">Cliente:</label>
<select name="ced_cli" required>
    <option value="">-- Seleccione --</option>
    <?php foreach ($clientes as $c): ?>
        <option value="<?= $c['cedula'] ?>"><?= $c['cedula'] . ' - ' . $c['nombre'] ?></option>
    <?php endforeach; ?>
</select>
