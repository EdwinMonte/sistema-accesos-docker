<?php
session_start();
require 'db.php';

// Obtener la dirección IP del cliente
$ip_address = $_SERVER['REMOTE_ADDR'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // Buscar al usuario por correo
    $sql = "SELECT id_usuario, nombre_completo, password FROM usuario WHERE correo = '$correo'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verificar la contraseña (recuerda que en la vida real se usa password_verify)
        if ($password == $user['password']) {
            // Login correcto
            $_SESSION['usuario_id'] = $user['id_usuario'];
            $_SESSION['usuario_nombre'] = $user['nombre_completo'];

            // Registrar en la bitácora como exitoso
            $conn->query("INSERT INTO bitacora (id_usuario, direccion_ip, exito) VALUES ('".$user['id_usuario']."', '$ip_address', TRUE)");

            header("Location: dashboard.php");
            exit();
        } else {
            // Contraseña incorrecta
            $conn->query("INSERT INTO bitacora (id_usuario, direccion_ip, exito) VALUES ('".$user['id_usuario']."', '$ip_address', FALSE)");
            header("Location: index.php?error=1");
            exit();
        }
    } else {
        // Usuario no encontrado
        header("Location: index.php?error=1");
        exit();
    }
}
$conn->close();
?>
