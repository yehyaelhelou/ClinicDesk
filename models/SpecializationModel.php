<?php
require_once 'BaseModel.php';

class SpecializationModel extends BaseModel {

    public function getAll(): array {
        $sql = "SELECT * FROM specializations ORDER BY name ASC";
        return $this->execute($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $name): int {
        $sql = "INSERT INTO specializations (name) VALUES (?)";
        $this->execute($sql, "s", [$name]);
        return $this->db->lastInsertId();
    }

    public function delete(int $id): bool {
        if (!$this->isSafeToDelete($id)) {
            return false;
        }
        $sql = "DELETE FROM specializations WHERE id = ?";
        return $this->execute($sql, "i", [$id]);
    }

    public function isSafeToDelete(int $id): bool {
        $sql = "SELECT COUNT(*) as total FROM doctors WHERE specialization_id = ?";
        $result = $this->execute($sql, "i", [$id]);
        return $result->fetch_assoc()['total'] === 0;
    }
}