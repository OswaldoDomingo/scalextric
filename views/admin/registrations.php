<?php
/**
 * /var/www/miguel/views/admin/registrations.php
 */
$raceId = (int)($_GET['id'] ?? 0);
$raceModel = new Race();
$race = $raceModel->getById($raceId);
$regModel = new Registration();
$registrations = $regModel->getByRace($raceId);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscritos - <?= htmlspecialchars($race['name'] ?? '') ?> - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
</head>
<body>
<img src="img/banner.png" alt="Banner Scalextric Club" class="main-banner">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color:#cc0000;">Inscritos: <?= htmlspecialchars($race['name'] ?? 'Carrera') ?></h2>
        <a href="index.php?page=admin_dashboard" class="btn btn-secondary">Volver</a>
    </div>
    <div class="card">
        <div class="card-body">
            <?php if (empty($registrations)): ?>
                <p class="text-muted">No hay participantes inscritos en esta carrera.</p>
            <?php else: ?>
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Coche</th>
                            <th>N.º Participación</th>
                            <th>Fecha inscripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?= htmlspecialchars($reg['name']) ?></td>
                            <td><?= htmlspecialchars($reg['email']) ?></td>
                            <td><?= htmlspecialchars($reg['car']) ?></td>
                            <td><strong style="color:#cc0000;"><?= htmlspecialchars($reg['participation_number']) ?></strong></td>
                            <td><?= htmlspecialchars($reg['registered_at']) ?></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-danger" onclick="if(confirm('¿Eliminar esta inscripción?')) location.href='index.php?page=admin_delete_registration&race_id=<?= $raceId ?>&id=<?= $reg['id'] ?>&csrf_token=<?= $_SESSION['csrf_token'] ?? '' ?>'">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>