<?php
require_once 'BaseModel.php';

class DoctorModel extends BaseModel {
    
    public function findByUserId(int $userId): ?array {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name as specialization_name 
                FROM doctors d 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE d.user_id = ?";
        $result = $this->execute($sql, "i", [$userId]);
        return $result->fetch_assoc() ?: null;
    }

    public function getAll(): array {
        $sql = "SELECT d.id, u.name, s.name as specialization_name, d.available_days 
                FROM doctors d 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id
                WHERE u.is_active = 1";
        return $this->execute($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllPaginated(int $page): array {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT d.*, u.name, u.email, u.is_active, s.name as specialization_name 
                FROM doctors d 
                JOIN users u ON d.user_id = u.id 
                JOIN specializations s ON d.specialization_id = s.id 
                ORDER BY u.created_at DESC LIMIT ? OFFSET ?";
        
        $result = $this->execute($sql, "ii", [$perPage, $offset]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(array $data): int {
        $sql = "INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days) 
                VALUES (?, ?, ?, ?, ?)";
        $this->execute($sql, "iisds", [
            $data['user_id'], 
            $data['specialization_id'], 
            $data['bio'], 
            $data['consultation_fee'], 
            $data['available_days']
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $doctorId, array $data): bool {
        $sql = "UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ? 
                WHERE id = ?";
        return $this->execute($sql, "isdsi", [
            $data['specialization_id'], 
            $data['bio'], 
            $data['consultation_fee'], 
            $data['available_days'], 
            $doctorId
        ]);
    }

    public function getAvailableDays(int $doctorId): array {
        $sql = "SELECT available_days FROM doctors WHERE id = ?";
        $result = $this->execute($sql, "i", [$doctorId]);
        $row = $result->fetch_assoc();
        return $row ? explode(',', $row['available_days']) : [];
    }
}