<?php
/**
 * /var/www/miguel/views/race_detail.php
 */
require_once __DIR__ . '/partials/header.php';

$raceId = (int)($_GET['id'] ?? 0);
$controller = new RaceController();
$race = $controller->show($raceId);

if (!$race):
?>
    <div class="alert alert-danger">Carrera no encontrada.</div>
    <?php require_once __DIR__ . '/partials/footer.php'; return;
endif;

$isFull = $race['available_spots'] <= 0;
$preview = $_SESSION['registration_preview'] ?? null;
unset($_SESSION['registration_preview']);
?>
<div class="row mb-4">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="fw-bold" style="color:var(--racing-red);"><?= htmlspecialchars($race['name']) ?></h2>
                    <?php if ($isFull): ?><span class="badge badge-full fs-6">CARRERA COMPLETA</span><?php endif; ?>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <p><strong><i class="bi bi-calendar3"></i> Fecha:</strong> <?= htmlspecialchars($race['date']) ?></p>
                        <p><strong><i class="bi bi-clock"></i> Inicio:</strong> <?= htmlspecialchars($race['start_time']) ?></p>
                    </div>
                    <div class="col-sm-6">
                        <p><strong><i class="bi bi-clock-history"></i> Fin:</strong> <?= htmlspecialchars($race['end_time']) ?></p>
                        <p><strong><i class="bi bi-geo-alt"></i> Ubicación:</strong> <?= htmlspecialchars($race['location']) ?></p>
                    </div>
                </div>
                <p><strong><i class="bi bi-people"></i> Plazas disponibles:</strong> <?= $race['available_spots'] ?> / <?= $race['max_participants'] ?></p>

                <?php if ($isFull): ?>
                    <div class="alert alert-danger">Carrera completa. No se aceptan más inscripciones.</div>
                <?php else: ?>
                    <?php if ($preview): ?>
                        <div class="card bg-dark border-info mb-3">
                            <div class="card-body">
                                <h5 class="text-info">Confirmar inscripción</h5>
                                <p><strong>Nombre:</strong> <?= htmlspecialchars($preview['name']) ?></p>
                                <p><strong>Email:</strong> <?= htmlspecialchars($preview['email']) ?></p>
                                <p><strong>Coche:</strong> <?= htmlspecialchars($preview['car']) ?></p>
                                <form method="POST" action="index.php?page=race_detail&id=<?= $race['id'] ?>&action=confirm">
                                    <input type="hidden" name="race_id" value="<?= $race['id'] ?>">
                                    <input type="hidden" name="name" value="<?= htmlspecialchars($preview['name']) ?>">
                                    <input type="hidden" name="email" value="<?= htmlspecialchars($preview['email']) ?>">
                                    <input type="hidden" name="car" value="<?= htmlspecialchars($preview['car']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                    <button type="submit" class="btn btn-racing">Confirmar inscripción</button>
                                    <a href="index.php?page=race_detail&id=<?= $race['id'] ?>" class="btn btn-secondary">Cancelar</a>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                        /*
                         * TODO: Uncomment when user auth is implemented
                         * if (!isset($_SESSION['participant_id'])) {
                         *     echo '<div class="alert alert-warning">Para inscribirte debes registrarte primero. <a href="index.php?page=register">Registrarse</a></div>';
                         * }
                         */
                        ?>
                        <form method="POST" action="index.php?page=race_detail&id=<?= $race['id'] ?>&action=preview">
                            <input type="hidden" name="race_id" value="<?= $race['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="name" class="form-control bg-dark text-light border-secondary" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control bg-dark text-light border-secondary" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Modelo del coche</label>
                                <input type="text" name="car" class="form-control bg-dark text-light border-secondary" required>
                            </div>
                            <button type="submit" class="btn btn-racing">Previsualizar inscripción</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>