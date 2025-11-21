<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

$mensaje = '';
$id_sus = $_GET['id'] ?? '';

if (!$id_sus) {
    header('Location: gestion_suscripciones.php');
    exit();
}

try {
    // Obtener datos de la suscripción
    $sql = "SELECT * FROM suscripciones WHERE id_suscripcion = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id_sus]);
    $suscripcion = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$suscripcion) {
        header('Location: gestion_suscripciones.php');
        exit();
    }

    // Obtener selects reales
    $tarifas = $conn->query("SELECT id_tarifa FROM tarifas ORDER BY id_tarifa")
                    ->fetchAll(PDO::FETCH_ASSOC);

    $espacios = $conn->query("SELECT id_espacio FROM espacios ORDER BY id_espacio")
                     ->fetchAll(PDO::FETCH_ASSOC);

    $clientes = $conn->query("SELECT cedula, nombre FROM clientes ORDER BY nombre")
                     ->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error cargando datos: " . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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

            $sql_update = "UPDATE suscripciones SET 
                fecha_inicio = :fec_ini,
                fecha_fin    = :fec_fin,
                placa        = :placa,
                valor_pagado = :val,
                tipo_vehiculo = :tipo,
                modelo_vehiculo = :modelo,
                id_tarifa = :tarifa,
                id_espacio = :espacio,
                cedula = :cedula
                WHERE id_suscripcion = :id";

            $stmt = $conn->prepare($sql_update);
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
                ':id'      => $id_sus
            ]);

            header("Location: gestion_suscripciones.php");
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al actualizar: " . $e->getMessage();
        }

    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Suscripción</title>
</head>
<body>

<h1>Editar Suscripción</h1>

<?php if ($mensaje): ?>
    <p style="color:#ff5c33;"><?= $mensaje ?></p>
<?php endif; ?>

<form method="POST">

    <label>ID:</label>
    <input type="text" value="<?= $suscripcion['id_suscripcion'] ?>" readonly>

    <label>Fecha Inicio:</label>
    <input type="date" name="fec_ini_sus" value="<?= $suscripcion['fecha_inicio'] ?>" required>

    <label>Fecha Fin:</label>
    <input type="date" name="fec_fin_sus" value="<?= $suscripcion['fecha_fin'] ?>" required>

    <label>Placa:</label>
    <input type="text" name="placa" value="<?= $suscripcion['placa'] ?>" required>

    <label>Valor Pagado:</label>
    <input type="number" step="0.01" name="val_pag" value="<?= $suscripcion['valor_pagado'] ?>" required>

    <label>Tipo Vehículo:</label>
    <select name="tip_veh" required>
        <option value="carro" <?= $suscripcion['tipo_vehiculo'] == 'carro' ? 'selected' : '' ?>>Carro</option>
        <option value="moto" <?= $suscripcion['tipo_vehiculo'] == 'moto' ? 'selected' : '' ?>>Moto</option>
    </select>

    <label>Modelo:</label>
    <input type="text" name="mod_veh" value="<?= $suscripcion['modelo_vehiculo'] ?>" required>

    <label>Tarifa:</label>
    <select name="id_tar" required>
        <?php foreach ($tarifas as $t): ?>
            <option value="<?= $t['id_tarifa'] ?>" 
                <?= $t['id_tarifa'] == $suscripcion['id_tarifa'] ? 'selected' : '' ?>>
                <?= $t['id_tarifa'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Espacio:</label>
    <select name="id_esp" required>
        <?php foreach ($espacios as $e): ?>
            <option value="<?= $e['id_espacio'] ?>" 
                <?= $e['id_espacio'] == $suscripcion['id_espacio'] ? 'selected' : '' ?>>
                <?= $e['id_espacio'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Cliente:</label>
    <select name="ced_cli" required>
        <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['cedula'] ?>" 
                <?= $c['cedula'] == $suscripcion['cedula'] ? 'selected' : '' ?>>
                <?= $c['cedula'] . ' - ' . $c['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Guardar Cambios</button>
</form>

<a href="gestion_suscripciones.php">Volver</a>

</body>
</html>
