<?php
/**
 * /var/www/miguel/views/admin/race_form.php
 */
$raceId = (int)($_GET['id'] ?? 0);
$race = null;
if ($raceId > 0) {
    $raceModel = new Race();
    $race = $raceModel->getById($raceId);
}
$isEdit = $race !== null && $race !== false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Editar' : 'Nueva' ?> Carrera - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
</head>
<body class="d-flex flex-column align-items-center justify-content-center vh-100">
<img src="img/banner.png" alt="Banner Scalextric Club" class="main-banner" style="position: absolute; top: 0; left: 0;">
<div class="card p-4" style="width:500px; margin-top: 200px;">
    <h3 class="text-center mb-4" style="color:#cc0000;"><?= $isEdit ? 'Editar' : 'Nueva' ?> Carrera</h3>
    <form method="POST" action="index.php?page=admin_save_race<?= $isEdit ? '&id=' . $race['id'] : '' ?>" class="needs-validation" novalidate>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($race['name'] ?? '') ?>" required>
            <div class="invalid-feedback">El nombre es obligatorio.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="date" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($race['date'] ?? '') ?>" required>
            <div class="invalid-feedback">La fecha es obligatoria.</div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Hora inicio</label>
                <input type="time" name="start_time" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($race['start_time'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Hora fin</label>
                <input type="time" name="end_time" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($race['end_time'] ?? '') ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Ubicación</label>
            <input type="text" name="location" class="form-control bg-dark text-light border-secondary" value="<?= htmlspecialchars($race['location'] ?? '') ?>" required>
            <div class="invalid-feedback">La ubicación es obligatoria.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Máximo participantes</label>
            <input type="number" name="max_participants" class="form-control bg-dark text-light border-secondary" min="1" value="<?= htmlspecialchars($race['max_participants'] ?? '') ?>" required>
            <div class="invalid-feedback">Indica el número máximo de participantes.</div>
        </div>
        <button type="submit" class="btn btn-danger w-100"><?= $isEdit ? 'Actualizar' : 'Crear' ?> Carrera</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) { event.preventDefault(); event.stopPropagation(); }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>
</body>
</html>