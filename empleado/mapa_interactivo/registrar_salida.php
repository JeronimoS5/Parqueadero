<?php
session_start();
require_once '../../conexion.php';

if (isset($_GET['id_esp'])) {
    $id_esp = $conn->real_escape_string($_GET['id_esp']);
    
    $sql = "
        SELECT r.*, t.prec_tar, t.tip_tar 
        FROM registro_parqueo r
        JOIN Tarifa t ON r.id_tar = t.id_tar
        WHERE r.id_esp = ? 
        AND r.fec_sal IS NULL
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_esp);
    $stmt->execute();
    $registro = $stmt->get_result()->fetch_assoc();

    if ($registro) {

        // Zona horaria correcta
        $tz = new DateTimeZone('America/Bogota');

        $entrada = new DateTime($registro['fec_ent'].' '.$registro['hor_ent'], $tz);
        $salida = new DateTime('now', $tz);

        $intervalo = $entrada->diff($salida);

        // Cálculo según tarifa
        $costo = match($registro['tip_tar']) {

            'hora' => max(
                ceil(
                    (($intervalo->days * 24 * 60) +
                    ($intervalo->h * 60) +
                    $intervalo->i +
                    ($intervalo->s > 0 ? 1 : 0)) / 60
                ),
                1
            ) * $registro['prec_tar'],

            'día' => max(
                $intervalo->days +
                (($intervalo->h > 0 || $intervalo->i > 0 || $intervalo->s > 0) ? 1 : 0),
                1
            ) * $registro['prec_tar'],

            'mensual' => max(
                ($intervalo->y * 12) + 
                $intervalo->m +
                (($intervalo->d > 0 || $intervalo->h > 0 || $intervalo->i > 0 || $intervalo->s > 0) ? 1 : 0),
                1
            ) * $registro['prec_tar'],
        };

        // Redondear para evitar decimales infinitos
        $costo = round($costo, 2);

        // Update con prepared statement
        $upd = $conn->prepare("
            UPDATE registro_parqueo
            SET fec_sal = CURDATE(), hor_sal = CURTIME(), val_pag = ?
            WHERE id_par = ?
        ");
        $upd->bind_param("di", $costo, $registro['id_par']);
        $upd->execute();

        // Liberar espacio
        $upd2 = $conn->prepare("UPDATE espacio_parqueo SET est_esp='disponible' WHERE id_esp=?");
        $upd2->bind_param("s", $id_esp);
        $upd2->execute();

        header("Location: mapa_interactivo.php?success=salida&costo=$costo");
        exit();
    }
}
?>
