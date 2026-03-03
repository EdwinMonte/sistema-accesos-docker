<?php
session_start();
// Si no hay sesión, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
require 'db.php';

// Consultar la bitácora con JOIN para obtener los nombres de usuario
$sql = "SELECT b.id_registro, u.nombre_completo, b.fecha_acceso, b.direccion_ip, b.exito 
        FROM bitacora b 
        JOIN usuario u ON b.id_usuario = u.id_usuario 
        ORDER BY b.fecha_acceso DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Premium - Sistema de Accesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg nav-cristal shadow-sm mb-5 fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 text-primary" href="#">
                <i class="bi bi-key-fill me-2"></i>Sistema de Accesos
            </a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-dark">
                    <i class="bi bi-person-circle me-1"></i> <?= $_SESSION['usuario_nombre'] ?>
                </span>
                <a href="cerrar_sesion.php" class="btn btn-outline-danger btn-sm rounded-pill">
                    <i class="bi bi-box-arrow-left me-1"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5 mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
            <h1 class="h2 fw-bold"><i class="bi bi-layout-text-sidebar-reverse me-2"></i> Bitácora de Accesos</h1>
        </div>
        
        <div class="card tarjeta-cristal p-4">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-primary rounded">
                        <tr>
                            <th>ID Registro</th>
                            <th>Usuario</th>
                            <th>Fecha y Hora</th>
                            <th>Dirección IP</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?= $row['id_registro'] ?></td>
                                    <td><?= $row['nombre_completo'] ?></td>
                                    <td><?= $row['fecha_acceso'] ?></td>
                                    <td><?= $row['direccion_ip'] ?></td>
                                    <td>
                                        <?php if ($row['exito']): ?>
                                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i> Correcto</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="bi bi-x-circle me-1"></i> Fallido</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i> No hay registros en la bitácora.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>
