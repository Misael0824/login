<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'modelo/conexion.php';

$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];
$userId = (int) $_SESSION['user_id'];

if ($userRole === 'admin') {
    $usersResult = $conexion->query("SELECT id, nombre, usuario, rol FROM usuarios ORDER BY id");
    $salesResult = $conexion->query("SELECT v.id, u.nombre AS usuario, v.producto, v.monto, v.fecha FROM ventas v JOIN usuarios u ON v.usuario_id = u.id ORDER BY v.fecha DESC LIMIT 10");
} else {
    $stmt = $conexion->prepare("SELECT id, producto, monto, fecha FROM ventas WHERE usuario_id = ? ORDER BY fecha DESC LIMIT 10");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $salesResult = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Bienvenido, <?= htmlspecialchars($userName) ?></span>
            <a class="btn btn-outline-light btn-sm" href="logout.php">Cerrar sesión</a>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Rol</h5>
                        <p class="card-text text-capitalize"><?= htmlspecialchars($userRole) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Resumen</h5>
                        <p class="mb-0">Este sistema ya permite iniciar sesión, identificar usuarios por rol y mostrar información según el tipo de cuenta.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h3>Ventas recientes</h3>
            <table class="table table-bordered bg-white">
                <thead class="table-dark">
                    <tr>
                        <?php if ($userRole === 'admin'): ?>
                            <th>Usuario</th>
                        <?php endif; ?>
                        <th>Producto</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($userRole === 'admin'): while ($sale = $salesResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($sale['usuario']) ?></td>
                            <td><?= htmlspecialchars($sale['producto']) ?></td>
                            <td>$<?= number_format((float) $sale['monto'], 2, '.', ',') ?></td>
                            <td><?= htmlspecialchars($sale['fecha']) ?></td>
                        </tr>
                    <?php endwhile; elseif ($salesResult): while ($sale = $salesResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($sale['producto']) ?></td>
                            <td>$<?= number_format((float) $sale['monto'], 2, '.', ',') ?></td>
                            <td><?= htmlspecialchars($sale['fecha']) ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="4" class="text-center">No hay ventas registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($userRole === 'admin'): ?>
        <div class="mt-4">
            <h3>Usuarios registrados</h3>
            <table class="table table-bordered bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $usersResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['nombre']) ?></td>
                            <td><?= htmlspecialchars($user['usuario']) ?></td>
                            <td><?= htmlspecialchars($user['rol']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
