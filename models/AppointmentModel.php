<?php
require_once 'BaseModel.php';

class AppointmentModel extends BaseModel {

    public function book(array $data): bool {
        try {
            $sql = "INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason) 
                    VALUES (?, ?, ?, ?, ?)";
            return $this->execute($sql, "iisss", [
                $data['patient_id'], 
                $data['doctor_id'], 
                $data['appt_date'], 
                $data['appt_time'], 
                $data['reason']
            ]);
        } catch (Exception $e) {
            return false; 
        }
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool {
        $sql = "SELECT COUNT(*) as count FROM appointments WHERE doctor_id = ? AND appt_date = ? AND appt_time = ? AND status != 'cancelled'";
        $result = $this->execute($sql, "iss", [$doctorId, $date, $time]);
        return $result->fetch_assoc()['count'] > 0;
    }

    public function findById(int $id): ?array {
        $sql = "SELECT a.*, p.name as patient_name, d_user.name as doctor_name, s.name as specialization 
                FROM appointments a 
                JOIN users p ON a.patient_id = p.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users d_user ON d.user_id = d_user.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE a.id = ?";
        $result = $this->execute($sql, "i", [$id]);
        return $result->fetch_assoc() ?: null;
    }

    private function buildDynamicQuery(string $baseSql, array $filters, string $scope = "", int $scopeId = 0) {
        $conditions = [];
        $params = [];
        $types = "";

        if ($scope === "patient") {
            $conditions[] = "a.patient_id = ?";
            $params[] = $scopeId;
            $types .= "i";
        } elseif ($scope === "doctor") {
            $conditions[] = "a.doctor_id = ?";
            $params[] = $scopeId;
            $types .= "i";
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $conditions[] = "a.status = ?";
            $params[] = $filters['status'];
            $types .= "s";
        }
        if (!empty($filters['start_date'])) {
            $conditions[] = "a.appt_date >= ?";
            $params[] = $filters['start_date'];
            $types .= "s";
        }
        if (!empty($filters['end_date'])) {
            $conditions[] = "a.appt_date <= ?";
            $params[] = $filters['end_date'];
            $types .= "s";
        }
        if (!empty($filters['doctor_id'])) {
            $conditions[] = "a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
            $types .= "i";
        }
        if (!empty($filters['patient_name'])) {
            $conditions[] = "p.name LIKE ?";
            $params[] = "%" . $filters['patient_name'] . "%";
            $types .= "s";
        }

        if (count($conditions) > 0) {
            $baseSql .= " WHERE " . implode(" AND ", $conditions);
        }

        return ['sql' => $baseSql, 'types' => $types, 'params' => $params];
    }

    public function getByPatient(int $patientId, int $page, array $filters): array {
        return $this->getPaginatedList("patient", $patientId, $page, $filters);
    }

    public function getByDoctor(int $doctorId, int $page, array $filters): array {
        return $this->getPaginatedList("doctor", $doctorId, $page, $filters);
    }

    public function getAll(int $page, array $filters): array {
        return $this->getPaginatedList("admin", 0, $page, $filters);
    }

    private function getPaginatedList(string $scope, int $scopeId, int $page, array $filters): array {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $baseSql = "SELECT a.*, p.name as patient_name, d_user.name as doctor_name, s.name as specialization 
                    FROM appointments a 
                    JOIN users p ON a.patient_id = p.id 
                    JOIN doctors d ON a.doctor_id = d.id 
                    JOIN users d_user ON d.user_id = d_user.id 
                    JOIN specializations s ON d.specialization_id = s.id";

        $queryData = $this->buildDynamicQuery($baseSql, $filters, $scope, $scopeId);
        
        $sql = $queryData['sql'] . " ORDER BY a.appt_date DESC, a.appt_time DESC LIMIT ? OFFSET ?";
        $queryData['types'] .= "ii";
        $queryData['params'][] = $perPage;
        $queryData['params'][] = $offset;

        $result = $this->execute($sql, $queryData['types'], $queryData['params']);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countFiltered(string $scope, int $scopeId, array $filters): int {
        $baseSql = "SELECT COUNT(*) as total FROM appointments a JOIN users p ON a.patient_id = p.id";
        $queryData = $this->buildDynamicQuery($baseSql, $filters, $scope, $scopeId);
        
        $result = $this->execute($queryData['sql'], $queryData['types'], $queryData['params']);
        return $result->fetch_assoc()['total'];
    }

    public function updateStatus(int $id, string $status, string $notes = "", ?int $cancelledBy = null, string $cancelReason = ""): bool {
        // جلب الحالة القديمة أولاً للتسجيل
        $old = $this->findById($id);
        $oldStatus = $old['status'] ?? 'unknown';
        
        $sql = "UPDATE appointments SET status = ?, doctor_notes = COALESCE(?, doctor_notes), cancelled_by = ?, cancellation_reason = ? WHERE id = ?";
        $result = $this->execute($sql, "ssisi", [$status, $notes, $cancelledBy, $cancelReason, $id]);
        
        // إذا نجح التحديث، سجل التغيير
        if ($result && $oldStatus !== $status) {
            $changedBy = Auth::currentUser()['id'] ?? $cancelledBy ?? 0;
            $logNote = !empty($cancelReason) ? "Cancellation reason: $cancelReason" : $notes;
            $this->logStatusChange($id, $changedBy, $oldStatus, $status, $logNote);
        }
        
        return $result;
    }

    // --- الدالة الخاصة بالتقارير (مكانها الصحيح هنا) ---
    public function getAllForReport(array $filters): array {
        $baseSql = "SELECT a.*, p.name as patient_name, d_user.name as doctor_name, s.name as specialization 
                    FROM appointments a 
                    JOIN users p ON a.patient_id = p.id 
                    JOIN doctors d ON a.doctor_id = d.id 
                    JOIN users d_user ON d.user_id = d_user.id 
                    JOIN specializations s ON d.specialization_id = s.id";

        $queryData = $this->buildDynamicQuery($baseSql, $filters, "admin", 0);
        $sql = $queryData['sql'] . " ORDER BY a.appt_date DESC, a.appt_time DESC";

        $result = $this->execute($sql, $queryData['types'], $queryData['params']);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // جلب الأوقات المحجوزة لطبيب معين في يوم معين
    public function getBookedTimes(int $doctorId, string $date): array {
        $sql = "SELECT appt_time FROM appointments WHERE doctor_id = ? AND appt_date = ? AND status != 'cancelled'";
        $result = $this->execute($sql, "is", [$doctorId, $date]);
        
        $times = [];
        while ($row = $result->fetch_assoc()) {
            $times[] = $row['appt_time'];
        }
        return $times;
    }

    // --- دوال إحصائيات لوحة التحكم ---
    
    public function getAdminDashboardStats(): array {
        $stats = ['today' => 0, 'weekly_status' => []];
        $sqlToday = "SELECT COUNT(*) as total FROM appointments WHERE appt_date = CURDATE()";
        $stats['today'] = $this->execute($sqlToday)->fetch_assoc()['total'];
        
        $sqlWeek = "SELECT status, COUNT(*) as total FROM appointments WHERE WEEK(appt_date) = WEEK(NOW()) GROUP BY status";
        $resultWeek = $this->execute($sqlWeek);
        while ($row = $resultWeek->fetch_assoc()) {
            $stats['weekly_status'][$row['status']] = $row['total'];
        }
        return $stats;
    }

    public function getRecentAppointments(int $limit = 5): array {
        $sql = "SELECT a.*, p.name as patient_name, d_user.name as doctor_name 
                FROM appointments a 
                JOIN users p ON a.patient_id = p.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users d_user ON d.user_id = d_user.id 
                ORDER BY a.created_at DESC LIMIT ?";
        return $this->execute($sql, "i", [$limit])->fetch_all(MYSQLI_ASSOC);
    }

    public function getDoctorDashboardStats(int $doctorId): array {
        $stats = ['month_total' => 0, 'pending' => 0, 'completed' => 0];
        $sqlMonth = "SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND MONTH(appt_date) = MONTH(CURDATE()) AND YEAR(appt_date) = YEAR(CURDATE())";
        $stats['month_total'] = $this->execute($sqlMonth, "i", [$doctorId])->fetch_assoc()['total'];
        
        $sqlStatus = "SELECT status, COUNT(*) as total FROM appointments WHERE doctor_id = ? GROUP BY status";
        $res = $this->execute($sqlStatus, "i", [$doctorId]);
        while($row = $res->fetch_assoc()){
            if($row['status'] == 'pending') $stats['pending'] = $row['total'];
            if($row['status'] == 'completed') $stats['completed'] = $row['total'];
        }
        return $stats;
    }

    public function getDoctorToday(int $doctorId): array {
        $sql = "SELECT a.*, p.name as patient_name FROM appointments a JOIN users p ON a.patient_id = p.id WHERE a.doctor_id = ? AND a.appt_date = CURDATE() AND a.status != 'cancelled' ORDER BY a.appt_time ASC";
        return $this->execute($sql, "i", [$doctorId])->fetch_all(MYSQLI_ASSOC);
    }

    public function getDoctorUpcoming(int $doctorId, int $limit = 5): array {
        $sql = "SELECT a.*, p.name as patient_name FROM appointments a JOIN users p ON a.patient_id = p.id WHERE a.doctor_id = ? AND a.appt_date > CURDATE() AND a.status IN ('pending', 'confirmed') ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT ?";
        return $this->execute($sql, "ii", [$doctorId, $limit])->fetch_all(MYSQLI_ASSOC);
    }

    public function getPatientDashboardStats(int $patientId): array {
        $stats = ['active' => 0, 'completed' => 0, 'prescriptions' => 0];
        $sql = "SELECT status, COUNT(*) as total FROM appointments WHERE patient_id = ? GROUP BY status";
        $res = $this->execute($sql, "i", [$patientId]);
        while($row = $res->fetch_assoc()){
            if(in_array($row['status'], ['pending', 'confirmed'])) $stats['active'] += $row['total'];
            if($row['status'] == 'completed') $stats['completed'] = $row['total'];
        }
        $sqlRx = "SELECT COUNT(*) as total FROM prescriptions pr JOIN appointments a ON pr.appointment_id = a.id WHERE a.patient_id = ?";
        $stats['prescriptions'] = $this->execute($sqlRx, "i", [$patientId])->fetch_assoc()['total'];
        return $stats;
    }

    public function getPatientUpcoming(int $patientId): ?array {
        $sql = "SELECT a.*, d_user.name as doctor_name, s.name as specialization 
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users d_user ON d.user_id = d_user.id 
                JOIN specializations s ON d.specialization_id = s.id 
                WHERE a.patient_id = ? AND CONCAT(a.appt_date, ' ', a.appt_time) >= NOW() 
                AND a.status IN ('pending', 'confirmed') 
                ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT 1";
        $res = $this->execute($sql, "i", [$patientId]);
        return $res->fetch_assoc() ?: null;
    }

    // تسجيل تغيير الحالة في جدول السجل
private function logStatusChange(int $appointmentId, int $changedBy, string $oldStatus, string $newStatus, ?string $note = null): bool {
    $sql = "INSERT INTO appointment_logs (appointment_id, changed_by_user_id, old_status, new_status, note) 
            VALUES (?, ?, ?, ?, ?)";
    return $this->execute($sql, "iisss", [$appointmentId, $changedBy, $oldStatus, $newStatus, $note]);
}
}