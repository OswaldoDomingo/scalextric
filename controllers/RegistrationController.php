<?php
/**
 * /var/www/miguel/controllers/RegistrationController.php
 */
class RegistrationController {
    private $registrationModel;
    private $raceModel;
    private $participantModel;

    public function __construct() {
        $this->registrationModel = new Registration();
        $this->raceModel = new Race();
        $this->participantModel = new Participant();
    }

    public function showForm(int $raceId) {
        $race = $this->raceModel->getById($raceId);
        if (!$race) return null;
        $race['available_spots'] = $this->raceModel->getAvailableSpots($raceId);
        $race['is_full'] = $race['available_spots'] <= 0;
        return $race;
    }

    public function preview(array $postData) {
        return [
            'name' => htmlspecialchars(trim($postData['name'] ?? '')),
            'email' => filter_var(trim($postData['email'] ?? ''), FILTER_SANITIZE_EMAIL),
            'car' => htmlspecialchars(trim($postData['car'] ?? '')),
            'race_id' => (int)filter_var($postData['race_id'] ?? 0, FILTER_VALIDATE_INT)
        ];
    }

    public function confirm(array $postData) {
        $name = htmlspecialchars(trim($postData['name'] ?? ''));
        $email = filter_var(trim($postData['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $car = htmlspecialchars(trim($postData['car'] ?? ''));
        $raceId = (int)filter_var($postData['race_id'] ?? 0, FILTER_VALIDATE_INT);

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Email no válido'];
        }

        $race = $this->raceModel->getById($raceId);
        if (!$race) {
            return ['error' => 'Carrera no encontrada'];
        }

        if ($this->raceModel->getAvailableSpots($raceId) <= 0) {
            return ['error' => 'La carrera está completa'];
        }

        $participant = $this->participantModel->getByEmail($email);
        if (!$participant) {
            $participantId = $this->participantModel->create([
                'name' => $name,
                'email' => $email,
                'car' => $car
            ]);
            $participant = $this->participantModel->getById($participantId);
        } else {
            $this->participantModel->update((int)$participant['id'], [
                'name' => $name,
                'car' => $car
            ]);
            $participant['name'] = $name;
            $participant['car'] = $car;
        }

        $participationNumber = ParticipationNumber::generateUnique($name, $email, $this->registrationModel);
        $registrationId = $this->registrationModel->create($raceId, (int)$participant['id'], $participationNumber);

        $mailSent = Mailer::sendConfirmation($participant, $race, $participationNumber);

        return [
            'success' => true,
            'participation_number' => $participationNumber,
            'registration_id' => $registrationId,
            'mail_sent' => $mailSent
        ];
    }
}