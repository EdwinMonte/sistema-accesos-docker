<?php
session_start();
// Si ya hay una sesión activa, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Premium - Sistema de Accesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex justify-content-center align-items-center">

    <div class="container">
        <div class="card p-5 mx-auto tarjeta-cristal" style="width: 100%; max-width: 450px;">
            <div class="text-center mb-5">
                <i class="bi bi-shield-lock-fill fs-1 text-primary"></i>
                <h2 class="fw-bold mt-2">Iniciar Sesión</h2>
                <p class="text-muted">Ingresa tus credenciales para continuar</p>
            </div>
            
            <?php
            // Mostrar mensaje de error si el login falló
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i> Correo o contraseña incorrectos.</div>';
            }
            ?>

            <form action="procesar_login.php" method="POST">
                
                <div class="position-relative mb-3">
                    <i class="bi bi-envelope icon-input"></i>
                    <div class="form-floating">
                        <input type="email" class="form-control rounded-pill" name="correo" placeholder="Correo electrónico" required>
                        <label>Correo Electrónico</label>
                    </div>
                </div>

                <div class="position-relative mb-5">
                    <i class="bi bi-lock icon-input"></i>
                    <div class="form-floating">
                        <input type="password" class="form-control rounded-pill" name="password" placeholder="Contraseña" required>
                        <label>Contraseña</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold fs-5">
                    Entrar <i class="bi bi-box-arrow-in-right ms-2"></i>
                </button>
                
                <div class="text-center mt-4">
                    <a href="registro.php" class="text-decoration-none text-secondary">¿No tienes cuenta? Regístrate aquí</a>
                </div>
            </form>

        </div>
    </div>

</body>
</html>
