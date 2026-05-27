<?php
/**
 * /var/www/miguel/views/register.php
 */
require_once __DIR__ . '/partials/header.php';
// FUTURE: Link to session login flow
?>
<div class="alert alert-info text-center">
    <i class="bi bi-info-circle"></i>
    Actualmente no es necesario estar registrado para inscribirse en las carreras.
    Puedes inscribirte directamente desde la carrera que elijas.
    <strong>En el futuro el registro previo será obligatorio.</strong>
</div>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h2 class="text-center mb-4" style="color:var(--racing-red);">Registro de Participante</h2>
                <form method="POST" action="index.php?page=register" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre completo</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="name" name="name" required>
                        <div class="invalid-feedback">El nombre es obligatorio.</div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control bg-dark text-light border-secondary" id="email" name="email" required>
                        <div class="invalid-feedback">Introduce un email válido.</div>
                    </div>
                    <div class="mb-3">
                        <label for="car" class="form-label">Modelo de coche</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="car" name="car" required>
                        <div class="invalid-feedback">El modelo del coche es obligatorio.</div>
                    </div>
                    <button type="submit" class="btn btn-racing w-100">Registrarse</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>