<?php
/**
 * /var/www/miguel/views/landing.php
 */
require_once __DIR__ . '/partials/header.php';

$raceController = new RaceController();
$races = $raceController->index();
$registrationModel = new Registration();
?>
<div class="row mb-4">
    <div class="col-12 text-center">
        <h1 class="fw-bold text-uppercase" style="color:var(--racing-red); letter-spacing:3px;">Próximas Carreras</h1>
        <p class="text-muted">Elige tu carrera e inscríbete para participar</p>
    </div>
</div>
<div class="row g-4">
    <?php if (empty($races)): ?>
        <div class="col-12 text-center"><p class="text-muted">No hay carreras programadas en este momento.</p></div>
    <?php else: ?>
        <?php foreach ($races as $race): ?>
            <?php
                $registered = $registrationModel->countByRace($race['id']);
                $available = $race['max_participants'] - $registered;
                $isFull = $available <= 0;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($race['name']) ?></h5>
                            <?php if ($isFull): ?>
                                <span class="badge badge-full">COMPLETA</span>
                            <?php endif; ?>
                        </div>
                        <p class="card-text">
                            <i class="bi bi-calendar3"></i> <?= htmlspecialchars($race['date']) ?><br>
                            <i class="bi bi-clock"></i> <?= htmlspecialchars($race['start_time']) ?><br>
                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($race['location']) ?><br>
                            <i class="bi bi-people"></i> Plazas: <?= $available ?>/<?= $race['max_participants'] ?>
                        </p>
                        <a href="index.php?page=race_detail&id=<?= $race['id'] ?>" class="btn btn-racing w-100">
                            <?= $isFull ? 'Ver detalles' : 'Inscribirse' ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>