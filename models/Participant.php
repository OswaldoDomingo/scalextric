<?php
/**
 * /var/www/miguel/models/Participant.php
 */
class Participant {
    private $db;

    public function __construct() {
        $this->db = DatabaseConnection::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM participants ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM participants WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByEmail(string $email) {
        $stmt = $this->db->prepare("SELECT * FROM participants WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data) {
        $stmt = $this->db->prepare("INSERT INTO participants (name, email, car) VALUES (:name, :email, :car)");
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'car' => $data['car']
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data) {
        $stmt = $this->db->prepare("UPDATE participants SET name = :name, car = :car WHERE id = :id");
        return $stmt->execute([
            'name' => $data['name'],
            'car' => $data['car'],
            'id' => $id
        ]);
    }

    public function delete(int $id) {
        $stmt = $this->db->prepare("DELETE FROM participants WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}