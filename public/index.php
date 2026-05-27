<?php
/**
 * /var/www/miguel/public/index.php
 */
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../models/' . $class . '.php',
        __DIR__ . '/../controllers/' . $class . '.php',
        __DIR__ . '/../helpers/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$page = $_GET['page'] ?? 'landing';
$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

function checkCsrf() {
    $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    if ($token !== ($_SESSION['csrf_token'] ?? '')) {
        die('CSRF token inválido');
    }
}

function requireAdmin() {
    $admin = new AdminController();
    if (!$admin->isAuthenticated()) {
        header('Location: index.php?page=admin_login');
        exit;
    }
}

switch ($page) {
    case 'landing':
        require __DIR__ . '/../views/landing.php';
        break;

    case 'race_detail':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'preview') {
            checkCsrf();
            $regController = new RegistrationController();
            $_SESSION['registration_preview'] = $regController->preview($_POST);
            header('Location: index.php?page=race_detail&id=' . $id);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'confirm') {
            checkCsrf();
            $regController = new RegistrationController();
            $result = $regController->confirm($_POST);
            if (isset($result['error'])) {
                $_SESSION['error'] = $result['error'];
            } else {
                $_SESSION['success'] = 'Inscripción confirmada. N.º: ' . $result['participation_number'];
            }
            header('Location: index.php?page=race_detail&id=' . $id);
            exit;
        }
        require __DIR__ . '/../views/race_detail.php';
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $participantModel = new Participant();
            $existing = $participantModel->getByEmail(filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL));
            if ($existing) {
                $_SESSION['error'] = 'El email ya está registrado. Puedes inscribirte directamente en una carrera.';
            } else {
                $participantModel->create([
                    'name' => htmlspecialchars(trim($_POST['name'])),
                    'email' => filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL),
                    'car' => htmlspecialchars(trim($_POST['car']))
                ]);
                $_SESSION['success'] = 'Registro completado. Ya puedes inscribirte en las carreras.';
            }
            header('Location: index.php?page=landing');
            exit;
        }
        require __DIR__ . '/../views/register.php';
        break;

    case 'admin_login':
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $admin = new AdminController();
            if ($admin->login($_POST)) {
                header('Location: index.php?page=admin_dashboard');
                exit;
            }
            $error = 'Credenciales incorrectas';
        }
        require __DIR__ . '/../views/admin/login.php';
        break;

    case 'admin_logout':
        $admin = new AdminController();
        $admin->logout();
        header('Location: index.php?page=admin_login');
        exit;

    case 'admin_dashboard':
        requireAdmin();
        require __DIR__ . '/../views/admin/dashboard.php';
        break;

    case 'admin_race_form':
        requireAdmin();
        require __DIR__ . '/../views/admin/race_form.php';
        break;

    case 'admin_save_race':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $controller = new RaceController();
            if ($id > 0) {
                $controller->adminEdit($_POST, $id);
            } else {
                $controller->adminCreate($_POST);
            }
        }
        header('Location: index.php?page=admin_dashboard');
        exit;

    case 'admin_delete_race':
        requireAdmin();
        checkCsrf();
        if ($id > 0) {
            $controller = new RaceController();
            $controller->adminDelete($id);
        }
        header('Location: index.php?page=admin_dashboard');
        exit;

    case 'admin_registrations':
        requireAdmin();
        require __DIR__ . '/../views/admin/registrations.php';
        break;

    case 'admin_delete_registration':
        requireAdmin();
        checkCsrf();
        $regId = (int)($_GET['id'] ?? 0);
        $raceId = (int)($_GET['race_id'] ?? 0);
        if ($regId > 0) {
            $regModel = new Registration();
            $regModel->delete($regId);
        }
        header('Location: index.php?page=admin_registrations&id=' . $raceId);
        exit;

    case 'admin_participants':
        requireAdmin();
        require __DIR__ . '/../views/admin/participants.php';
        break;

    case 'admin_delete_participant':
        requireAdmin();
        checkCsrf();
        if ($id > 0) {
            $admin = new AdminController();
            $admin->deleteParticipant($id);
        }
        header('Location: index.php?page=admin_participants');
        exit;

    default:
        require __DIR__ . '/../views/landing.php';
        break;
}