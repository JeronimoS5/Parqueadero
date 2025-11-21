<?php
session_start();

// VALIDAR ADMIN (rol_id = 1)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol_id'] != 1) {
    header("Location: ../../login/login.php");
    exit();
}

require_once '../../conexion.php'; // PDO correcto

// FECHAS POR DEFECTO
$fecha_inicio = date('Y-m-01');
$fecha_fin = date('Y-m-d');

$datos = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    try {
        $sql = "SELECT 
                    DATE(fecha) AS fecha,
                    SUM(total_dia) AS total
                FROM cierres_caja
                WHERE DATE(fecha) BETWEEN :inicio AND :fin
                GROUP BY DATE(fecha)
                ORDER BY DATE(fecha) ASC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':inicio' => $fecha_inicio,
            ':fin' => $fecha_fin
        ]);

        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Error al obtener datos: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Cierre - RX-7</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background:#000; color:#fff; font-family:Arial; padding:20px; }
        h1 { text-align:center; color:#FF6A00; text-shadow:0 0 10px #FF6A00; }
        .reporte-container {
            max-width:1200px; margin:auto; background:#111; padding:25px;
            border-radius:15px; box-shadow:0 0 20px #FF6A00;
        }
        .filtros {
            display:flex; gap:15px; margin-bottom:30px; flex-wrap:wrap;
        }
        input, button {
            padding:12px; border-radius:8px; border:none; font-size:16px;
        }
        input {
            background:#222; color:#fff; border:1px solid #FF6A00; min-width:200px;
        }
        button {
            background:#FF6A00; color:#000; font-weight:bold;
            cursor:pointer; transition:0.3s; min-width:180px;
        }
        button:hover { background:#ff8c33; transform:scale(1.05); }
        .chart-container { margin-top:30px; height:500px; padding:15px; }
    </style>
</head>

<body>

<h1>Reportes de Cierre de Caja</h1>

<div class="reporte-container">

    <form method="POST">
        <div class="filtros">
            <input type="date" name="fecha_inicio" value="<?= $fecha_inicio ?>" required>
            <input type="date" name="fecha_fin" value="<?= $fecha_fin ?>" required>
            <button type="submit">Generar Reporte</button>
        </div>
    </form>

    <?php if (!empty($datos)): ?>
        <div class="chart-container">
            <canvas id="myChart"></canvas>
        </div>
    <?php else: ?>
        <p style="text-align:center; color:#FF6A00;">No hay datos para el rango seleccionado</p>
    <?php endif; ?>

</div>

<?php if (!empty($datos)): ?>
<script>
    const etiquetas = <?= json_encode(array_column($datos, 'fecha')) ?>;
    const valores = <?= json_encode(array_column($datos, 'total')) ?>;

    new Chart(document.getElementById('myChart'), {
        type: 'line',
        data: {
            labels: etiquetas,
            datasets: [{
                label: 'Total por Día',
                data: valores,
                borderColor: '#FF6A00',
                backgroundColor: '#FF6A0066',
                borderWidth: 3,
                pointBackgroundColor: '#FF6A00',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
<?php endif; ?>

</body>
</html>
