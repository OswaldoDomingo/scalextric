<?php
/**
 * /var/www/miguel/views/admin/participants.php
 */
$adminController = new AdminController();
$participants = $adminController->listParticipants();
$registrationModel = new Registration();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participantes - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/estilos.css">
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
                <li class="nav-item"><a class="nav-link" href="index.php?page=admin_dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=admin_race_form"><i class="bi bi-plus-circle"></i> Nueva Carrera</a></li>
                <li class="nav-item"><a class="nav-link active" href="index.php?page=admin_participants"><i class="bi bi-people"></i> Participantes</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="index.php?page=admin_logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
            </ul>
        </nav>
        <main class="col-md-10 p-4">
            <h2 class="mb-4" style="color:#cc0000;">Participantes</h2>
            <div class="card">
                <div class="card-body">
                    <?php if (empty($participants)): ?>
                        <p class="text-muted">No hay participantes registrados.</p>
                    <?php else: ?>
                        <table class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Coche</th>
                                    <th>Carreras (N.º)</th>
                                    <th>Registrado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($participants as $p): 
                                    $races = $registrationModel->getByParticipant((int)$p['id']);
                                ?>
                                <tr>
                                    <td><?= $p['id'] ?></td>
                                    <td><?= htmlspecialchars($p['name']) ?></td>
                                    <td><?= htmlspecialchars($p['email']) ?></td>
                                    <td><?= htmlspecialchars($p['car']) ?></td>
                                    <td>
                                        <?php if (empty($races)): ?>
                                            <span class="text-muted">—</span>
                                        <?php else: ?>
                                            <?php foreach ($races as $r): ?>
                                                <span class="badge bg-info me-1" title="N.º: <?= htmlspecialchars($r['participation_number']) ?>">
                                                    <?= htmlspecialchars($r['race_name']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($p['created_at']) ?></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-danger" onclick="if(confirm('¿Eliminar a <?= htmlspecialchars(addslashes($p['name'])) ?>?')) location.href='index.php?page=admin_delete_participant&id=<?= $p['id'] ?>&csrf_token=<?= $_SESSION['csrf_token'] ?>'">Eliminar</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>