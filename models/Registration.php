<?php
/**
 * /var/www/miguel/models/Registration.php
 */
class Registration {
    private $db;

    public function __construct() {
        $this->db = DatabaseConnection::getInstance()->getConnection();
    }

    public function getByRace(int $raceId) {
        $stmt = $this->db->prepare("SELECT registrations.*, participants.name, participants.email, participants.car FROM registrations JOIN participants ON registrations.participant_id = participants.id WHERE registrations.race_id = :race_id ORDER BY registrations.registered_at ASC");
        $stmt->execute(['race_id' => $raceId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByParticipant(int $participantId) {
        $stmt = $this->db->prepare("SELECT registrations.*, races.name as race_name, races.date as race_date FROM registrations JOIN races ON registrations.race_id = races.id WHERE registrations.participant_id = :participant_id ORDER BY registrations.registered_at DESC");
        $stmt->execute(['participant_id' => $participantId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $raceId, int $participantId, string $participationNumber) {
        $stmt = $this->db->prepare("INSERT INTO registrations (race_id, participant_id, participation_number) VALUES (:race_id, :participant_id, :participation_number)");
        $stmt->execute([
            'race_id' => $raceId,
            'participant_id' => $participantId,
            'participation_number' => $participationNumber
        ]);
        return $this->db->lastInsertId();
    }

    public function delete(int $id) {
        $stmt = $this->db->prepare("DELETE FROM registrations WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function numberExists(string $number): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE participation_number = :number");
        $stmt->execute(['number' => $number]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    public function countByRace(int $raceId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE race_id = :race_id");
        $stmt->execute(['race_id' => $raceId]);
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
}