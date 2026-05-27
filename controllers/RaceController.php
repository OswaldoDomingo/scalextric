<?php
/**
 * /var/www/miguel/controllers/RaceController.php
 */
class RaceController {
    private $raceModel;

    public function __construct() {
        $this->raceModel = new Race();
    }

    public function index() {
        return $this->raceModel->getAll();
    }

    public function show(int $id) {
        $race = $this->raceModel->getById($id);
        if (!$race) return null;
        $race['available_spots'] = $this->raceModel->getAvailableSpots($id);
        return $race;
    }

    public function adminIndex() {
        $races = $this->raceModel->getAll();
        foreach ($races as &$race) {
            $regCount = (new Registration())->countByRace($race['id']);
            $race['registered_count'] = $regCount;
            $race['available'] = $race['max_participants'] - $regCount;
        }
        return $races;
    }

    public function adminCreate(array $data) {
        $data['name'] = htmlspecialchars(trim($data['name']));
        $data['location'] = htmlspecialchars(trim($data['location']));
        $data['max_participants'] = (int)filter_var($data['max_participants'], FILTER_VALIDATE_INT);
        $data['date'] = filter_var($data['date'], FILTER_SANITIZE_STRING);
        $data['start_time'] = filter_var($data['start_time'], FILTER_SANITIZE_STRING);
        $data['end_time'] = filter_var($data['end_time'], FILTER_SANITIZE_STRING);
        return $this->raceModel->create($data);
    }

    public function adminEdit(array $data, int $id) {
        $data['name'] = htmlspecialchars(trim($data['name']));
        $data['location'] = htmlspecialchars(trim($data['location']));
        $data['max_participants'] = (int)filter_var($data['max_participants'], FILTER_VALIDATE_INT);
        $data['date'] = filter_var($data['date'], FILTER_SANITIZE_STRING);
        $data['start_time'] = filter_var($data['start_time'], FILTER_SANITIZE_STRING);
        $data['end_time'] = filter_var($data['end_time'], FILTER_SANITIZE_STRING);
        return $this->raceModel->update($id, $data);
    }

    public function adminDelete(int $id) {
        return $this->raceModel->delete($id);
    }
}