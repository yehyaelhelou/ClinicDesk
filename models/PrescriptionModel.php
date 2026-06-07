<?php
require_once 'BaseModel.php';

class PrescriptionModel extends BaseModel {

    public function findByAppointmentId(int $apptId): ?array {
        $sql = "SELECT * FROM prescriptions WHERE appointment_id = ?";
        $result = $this->execute($sql, "i", [$apptId]);
        return $result->fetch_assoc() ?: null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path) 
                VALUES (?, ?, ?, ?, ?)";
        $this->execute($sql, "issss", [
            $data['appointment_id'], 
            $data['diagnosis'], 
            $data['medications'], 
            $data['notes'], 
            $data['file_path']
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE prescriptions SET diagnosis = ?, medications = ?, notes = ?, file_path = COALESCE(?, file_path) 
                WHERE id = ?";
        return $this->execute($sql, "ssssi", [
            $data['diagnosis'], 
            $data['medications'], 
            $data['notes'], 
            $data['file_path'], 
            $id
        ]);
    }

    public function getByPatient(int $patientId): array {
        $sql = "SELECT pr.*, a.appt_date, d_user.name as doctor_name 
                FROM prescriptions pr 
                JOIN appointments a ON pr.appointment_id = a.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users d_user ON d.user_id = d_user.id 
                WHERE a.patient_id = ? 
                ORDER BY pr.created_at DESC";
        $result = $this->execute($sql, "i", [$patientId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // الدالة المسؤولة عن عرض تفاصيل الوصفة بالكامل
    public function getDetailsById(int $prescriptionId): ?array {
        $sql = "SELECT pr.*, a.appt_date, d_user.name as doctor_name 
                FROM prescriptions pr 
                JOIN appointments a ON pr.appointment_id = a.id 
                JOIN doctors d ON a.doctor_id = d.id 
                JOIN users d_user ON d.user_id = d_user.id 
                WHERE pr.id = ?";
        $result = $this->execute($sql, "i", [$prescriptionId]);
        return $result->fetch_assoc() ?: null;
    }
}