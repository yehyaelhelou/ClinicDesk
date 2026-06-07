<?php
require_once 'BaseModel.php';

class UserModel extends BaseModel {
    
    public function findById(int $id): ?array {
        $result = $this->execute("SELECT * FROM users WHERE id = ?", "i", [$id]);
        return $result->fetch_assoc() ?: null;
    }

    public function findByEmail(string $email): ?array {
        $result = $this->execute("SELECT * FROM users WHERE email = ?", "s", [$email]);
        return $result->fetch_assoc() ?: null;
    }

    public function create(array $data): int {
        // يتم التأكد من تشفير كلمة المرور في الـ Controller قبل الإرسال هنا
        $sql = "INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)";
        $this->execute($sql, "sssss", [
            $data['name'], 
            $data['email'], 
            $data['password'], 
            $data['role'], 
            $data['phone']
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?";
        return $this->execute($sql, "sssi", [$data['name'], $data['phone'], $data['avatar'], $id]);
    }

    public function updatePassword(int $id, string $newHash): bool {
        // يتم تصفير first_login بعد تغيير كلمة المرور لأول مرة
        return $this->execute("UPDATE users SET password = ?, first_login = 0 WHERE id = ?", "si", [$newHash, $id]);
    }

    public function getAllPaginated(int $page, string $role = ""): array {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM users";
        $types = "";
        $params = [];

        if (!empty($role)) {
            $sql .= " WHERE role = ?";
            $types .= "s";
            $params[] = $role;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $types .= "ii";
        $params[] = $perPage;
        $params[] = $offset;

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll(string $role = ""): int {
        $sql = "SELECT COUNT(*) as total FROM users";
        $types = "";
        $params = [];
        
        if (!empty($role)) {
            $sql .= " WHERE role = ?";
            $types .= "s";
            $params[] = $role;
        }
        
        $result = $this->execute($sql, $types, $params);
        return $result->fetch_assoc()['total'];
    }

    public function toggleActive(int $id): bool {
        return $this->execute("UPDATE users SET is_active = NOT is_active WHERE id = ?", "i", [$id]);
    }

    public function updateAvatar(int $id, string $avatarName): bool {
        return $this->execute("UPDATE users SET avatar = ? WHERE id = ?", "si", [$avatarName, $id]);
    }

    public function updateProfileAndStatus(int $id, string $name, string $phone, int $isActive): bool {
        $sql = "UPDATE users SET name = ?, phone = ?, is_active = ? WHERE id = ?";
        return $this->execute($sql, "ssii", [$name, $phone, $isActive, $id]);
    }

    public function getRoleStats(): array {
        $sql = "SELECT role, COUNT(*) as total FROM users GROUP BY role";
        return $this->execute($sql)->fetch_all(MYSQLI_ASSOC);
    }
}