<?php
/**
 * /var/www/miguel/models/Race.php
 */
class Race {
    private $db;

    public function __construct() {
        $this->db = DatabaseConnection::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM races ORDER BY date ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM races WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data) {
        $stmt = $this->db->prepare("INSERT INTO races (name, date, start_time, end_time, location, max_participants) VALUES (:name, :date, :start_time, :end_time, :location, :max_participants)");
        $stmt->execute([
            'name' => $data['name'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'],
            'max_participants' => $data['max_participants']
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data) {
        $stmt = $this->db->prepare("UPDATE races SET name=:name, date=:date, start_time=:start_time, end_time=:end_time, location=:location, max_participants=:max_participants WHERE id=:id");
        return $stmt->execute([
            'name' => $data['name'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'],
            'max_participants' => $data['max_participants'],
            'id' => $id
        ]);
    }

    public function delete(int $id) {
        $stmt = $this->db->prepare("DELETE FROM races WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getAvailableSpots(int $id) {
        $race = $this->getById($id);
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE race_id = :id");
        $stmt->execute(['id' => $id]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        return $race['max_participants'] - $count;
    }
}