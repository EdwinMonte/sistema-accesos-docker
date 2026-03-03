<?php
require 'db.php';
$mensaje = '';

// Si el formulario fue enviado...
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password']; 
    $tipo = $_POST['tipo_usuario'];

    // Preparamos el INSERT para evitar inyecciones SQL
    $stmt = $conn->prepare("INSERT INTO usuario (nombre_completo, correo, password, id_tipo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $nombre, $correo, $password, $tipo);

    if ($stmt->execute()) {
        // Redirigir al login con un mensaje de éxito
        header("Location: index.php?registro=exito");
        exit();
    } else {
        $mensaje = '<div class="alert alert-danger mt-3 mb-0"><i class="bi bi-exclamation-octagon-fill me-2"></i> Error al registrar: ' . $conn->error . '</div>';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Premium - Sistema de Accesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex justify-content-center align-items-center">

    <div class="container py-5">
        <div class="card p-5 mx-auto tarjeta-cristal" style="width: 100%; max-width: 600px;">
            <div class="text-center mb-5">
                <i class="bi bi-person-plus-fill fs-1 text-primary"></i>
                <h2 class="fw-bold mt-2">Crear Nueva Cuenta</h2>
                <p class="text-muted">Ingresa los datos del nuevo usuario</p>
            </div>

            <?= $mensaje ?>

            <form action="registro.php" method="POST">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="position-relative">
                            <i class="bi bi-person-badge icon-input"></i>
                            <div class="form-floating">
                                <input type="text" class="form-control rounded-pill" name="nombre" placeholder="Nombre Completo" required>
                                <label>Nombre Completo</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="position-relative">
                            <i class="bi bi-envelope icon-input"></i>
                            <div class="form-floating">
                                <input type="email" class="form-control rounded-pill" name="correo" placeholder="Correo" required>
                                <label>Correo Electrónico</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="position-relative">
                            <i class="bi bi-lock icon-input"></i>
                            <div class="form-floating">
                                <input type="password" class="form-control rounded-pill" name="password" placeholder="Contraseña" required>
                                <label>Contraseña</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="position-relative">
                            <i class="bi bi-shield-lock icon-input"></i>
                            <div class="form-floating">
                                <select class="form-select rounded-pill" name="tipo_usuario" required>
                                    <option selected disabled value="">Selecciona el rol...</option>
                                    <option value="1">Administrador</option>
                                    <option value="2">Operador</option>
                                    <option value="3">Invitado</option>
                                </select>
                                <label>Tipo de Usuario</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button class="btn btn-primary rounded-pill w-100 py-3 fw-bold fs-5" type="submit">
                        Registrar Usuario <i class="bi bi-arrow-right-circle ms-2"></i>
                    </button>
                    <div class="mt-4">
                        <a href="index.php" class="text-decoration-none text-secondary">Volver al inicio de sesión</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
