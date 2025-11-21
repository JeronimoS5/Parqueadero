<?php
session_start();

// Validar rol
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_usu'] !== 'empleado') {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php';

$mensaje = "";
$total_general = 0;
$fecha = date('Y-m-d');

// Obtener ID real del usuario
$usuario_id = $_SESSION['usuario']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fecha = $_POST['fec_cie'];

    try {
        // 1. Calcular total del día desde pagos
        $sql_total = "SELECT COALESCE(SUM(valor), 0) AS total FROM pagos WHERE fecha = :fecha";
        $stmt = $conn->prepare($sql_total);
        $stmt->execute([':fecha' => $fecha]);
        $total_general = $stmt->fetchColumn();

        // 2. Insertar cierre
        $sql_insert = "INSERT INTO cierre_caja (fec_cie, tot_cie, usuario_id)
                       VALUES (:fec_cie, :tot_cie, :usuario_id)";

        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->execute([
            ':fec_cie'     => $fecha,
            ':tot_cie'     => $total_general,
            ':usuario_id'  => $usuario_id
        ]);

        header("Location: gestion_cierre.php");
        exit();

    } catch (PDOException $e) {
        $mensaje = "Error al registrar cierre: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cierre de Caja - RX-7</title>

    <style>
        body { background:#000; color:#fff; font-family:Arial; padding:20px; }
        h1 { text-align:center; color:#FF6A00; }
        .container {
            max-width:600px; margin:auto; background:#111; padding:20px;
            border-radius:12px; box-shadow:0 0 15px #FF6A00;
        }
        .total-box {
            background:#222; padding:15px; border-radius:8px;
            text-align:center; margin:15px 0; font-size:1.2em;
        }
        label { display:block; margin-top:12px; font-weight:bold; }
        input { width:100%; padding:8px; border-radius:8px; background:#222; color:#fff; border:none; }
        button {
            width:100%; padding:10px; background:#FF6A00; color:#000;
            border:none; border-radius:8px; cursor:pointer; font-weight:bold;
        }
        button:hover { background:#ff8c33; }
        a { display:block; text-align:center; color:#FF6A00; margin-top:15px; text-decoration:none; }
    </style>
</head>
<body>

<h1>Cierre Diario de Caja</h1>

<div class="container">

    <?php if ($mensaje): ?>
        <div class="mensaje" style="color:#ff5c33;"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Fecha de cierre:</label>
        <input type="date" name="fec_cie" value="<?= $fecha ?>" required>

        <div class="total-box">
            <p>TOTAL DEL DÍA</p>
            <h3>$<?= number_format($total_general, 0) ?></h3>
        </div>

        <button type="submit">Registrar cierre</button>
    </form>

    <a href="gestion_cierre.php">Ver historial</a>

</div>

</body>
</html>
