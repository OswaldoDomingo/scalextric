<?php
/**
 * /var/www/miguel/controllers/AdminController.php
 */
class AdminController {
    private $raceModel;
    private $registrationModel;
    private $participantModel;

    public function __construct() {
        $this->raceModel = new Race();
        $this->registrationModel = new Registration();
        $this->participantModel = new Participant();
    }

    public function isAuthenticated(): bool {
        return isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true;
    }

    public function login(array $postData) {
        $username = trim($postData['username'] ?? '');
        $password = $postData['password'] ?? '';

        if ($username === ADMIN_USER && password_verify($password, ADMIN_PASS_HASH)) {
            $_SESSION['admin_authenticated'] = true;
            return true;
        }
        return false;
    }

    public function logout() {
        unset($_SESSION['admin_authenticated']);
        session_destroy();
    }

    public function dashboard() {
        return [
            'total_races' => count($this->raceModel->getAll()),
            'total_participants' => count($this->participantModel->getAll()),
            'total_registrations' => 0,
            'recent_races' => $this->raceModel->getAll()
        ];
    }

    public function listParticipants() {
        return $this->participantModel->getAll();
    }

    public function deleteParticipant(int $id) {
        return $this->participantModel->delete($id);
    }
}