<?php
session_start();
require_once '../conexion.php'; // Conexión a la base de datos

/* ============================
   REGISTRO DE USUARIO
   ============================ */
if (isset($_POST['register'])) {

    $user = $_POST['usuario'];
    $nom = $_POST['nombre'];
    $pass = $_POST['password']; // NO HASH porque en tu tabla no hay hash
    $rol = $_POST['rol_id'];

    // Verificar si el usuario existe
    $check = $conn->query("SELECT * FROM usuarios WHERE usuario='$user'");

    if ($check->num_rows == 0) {

        $sql = "INSERT INTO usuarios (usuario, nombre, password, rol_id, activo)
                VALUES ('$user', '$nom', '$pass', '$rol', 1)";

        if ($conn->query($sql)) {
            echo "<script>alert('Usuario registrado con éxito');</script>";
        } else {
            echo "<script>alert('Error al registrar: ".$conn->error."');</script>";
        }

    } else {
        echo "<script>alert('El usuario ya existe');</script>";
    }
}

/* ============================
   LOGIN DE USUARIO
   ============================ */
if (isset($_POST['login'])) {

    $user = $_POST['usuario'];
    $pass_ingresada = $_POST['password'];

    $res = $conn->query("SELECT * FROM usuarios WHERE usuario='$user' LIMIT 1");

    if ($res->num_rows == 1) {

        $row = $res->fetch_assoc();

        // Comparar contraseña sin hash
        if ($pass_ingresada === $row['password']) {

            $_SESSION['usuario'] = $row;

            // Redirección según rol_id
            if ($row['rol_id'] == 1) {
                header("Location: ../admin/admin_index.php");
                exit();
            } elseif ($row['rol_id'] == 2) {
                header("Location: ../empleado/empleado_index.php");
                exit();
            } else {
                echo "<script>alert('Rol inválido');</script>";
            }

        } else {
            echo "<script>alert('Contraseña incorrecta');</script>";
        }

    } else {
        echo "<script>alert('Usuario no encontrado');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login y Registro - RX-7</title>
    <style>
        body {
            margin: 0;
            background: linear-gradient(to right, #000000, #FF6A00);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-box {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            width: 400px;
        }
        .form-box h2 {
            text-align: center;
            color: #000000;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }
        button {
            background-color: #FF6A00;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
        }
        button:hover {
            background-color: #e55c00;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Iniciar sesión</h2>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required />
            <input type="password" name="password" placeholder="Contraseña" required />
            <button name="login">Entrar</button>
        </form>

        <hr />
        <h2>Registrarse</h2>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required />
            <input type="text" name="nombre" placeholder="Nombre completo" required />
            <input type="password" name="password" placeholder="Contraseña" required />
            <select name="rol_id">
                <option value="1">Administrador</option>
                <option value="2">Empleado</option>
            </select>
            <button name="register">Registrarse</button>
        </form>
    </div>
</body>
</html>