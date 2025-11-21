<?php
session_start();

// Eliminar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Redirigir al login (ruta correcta)
header("Location: ../login/login.php");
exit();
?>
