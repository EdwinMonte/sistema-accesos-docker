<?php
$host = "db"; // En Docker, el host es el nombre del servicio
$user = "admin_accesos";
$pass = "secretpassword";
$dbname = "gestion_accesos";

// Crear conexión
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
