<?php
/**
 * /var/www/miguel/views/admin/dashboard.php
 */
$adminController = new AdminController();
$data = $adminController->dashboard();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
</head>
<body>
<img src="img/banner.png" alt="Banner Scalextric Club" class="main-banner">
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 sidebar p-0">
            <div class="p-3">
                <h5 class="fw-bold" style="color:#cc0000;">Admin Panel</h5>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active" href="index.php?page=admin_dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=admin_race_form"><i class="bi bi-plus-circle"></i> Nueva Carrera</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=admin_participants"><i class="bi bi-people"></i> Participantes</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="index.php?page=admin_logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
            </ul>
        </nav>
        <main class="col-md-10 p-4">
            <h2 class="mb-4" style="color:#cc0000;">Dashboard</h2>
            <div class="row mb-4">
                <div class="col-md-3"><div class="card stats-card p-3"><h6>Total Carreras</h6><h3 class="fw-bold"><?= $data['total_races'] ?></h3></div></div>
                <div class="col-md-3"><div class="card stats-card p-3"><h6>Participantes</h6><h3 class="fw-bold"><?= $data['total_participants'] ?></h3></div></div>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Carreras</h5>
                    <a href="index.php?page=admin_race_form" class="btn btn-danger btn-sm">Nueva Carrera</a>
                </div>
                <div class="card-body">
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Fecha</th>
                                <th>Plazas</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['recent_races'] as $race): ?>
                            <?php
                                $regModel = new Registration();
                                $used = $regModel->countByRace($race['id']);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($race['name']) ?></td>
                                <td><?= htmlspecialchars($race['date']) ?></td>
                                <td><?= $used ?>/<?= $race['max_participants'] ?></td>
                                <td>
                                    <a href="index.php?page=admin_race_form&id=<?= $race['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                    <a href="index.php?page=admin_registrations&id=<?= $race['id'] ?>" class="btn btn-sm btn-info">Inscritos</a>
                                    <a href="#" class="btn btn-sm btn-danger" onclick="if(confirm('¿Eliminar esta carrera?')) location.href='index.php?page=admin_delete_race&id=<?= $race['id'] ?>&csrf_token=<?= $_SESSION['csrf_token'] ?>'">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>