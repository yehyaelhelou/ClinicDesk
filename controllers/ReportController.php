<?php
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php'; // ضروري لجلب قائمة الأطباء لفلتر البحث

class ReportController {
    private $apptModel;
    private $doctorModel;

    public function __construct() {
        Auth::requireRole('admin');
        $this->apptModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    public function index() {
        $filters = [
            'start_date' => $_GET['start_date'] ?? '',
            'end_date'   => $_GET['end_date'] ?? '',
            'doctor_id'  => (int)($_GET['doctor_id'] ?? 0),
            'status'     => $_GET['status'] ?? 'all'
        ];

        // جلب قائمة الأطباء لملء قائمة الفلترة في واجهة التقرير
        $doctors = $this->doctorModel->getAll();

        $appointments = [];
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            
            // تحقق منطقي: لا يمكن أن يكون تاريخ البداية بعد تاريخ النهاية
            if (strtotime($filters['start_date']) > strtotime($filters['end_date'])) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'تاريخ البداية لا يمكن أن يكون بعد تاريخ النهاية.'];
                $filters['start_date'] = '';
                $filters['end_date'] = '';
            } else {
                // جلب كافة البيانات للتقرير بدون قيود الصفحات (Pagination)
                $appointments = $this->apptModel->getAllForReport($filters);
            }
        }

        // التحقق من طلب التصدير إلى CSV
        if (isset($_GET['export']) && $_GET['export'] === 'csv' && !empty($appointments)) {
            $this->exportCsv($appointments);
        }

        require_once __DIR__ . '/../views/reports/index.php';
    }

    private function exportCsv(array $appointments) {
        $filename = "clinic_report_" . date('Y-m-d_H-i') . ".csv";
        
        // تنظيف أي مخرجات سابقة (Buffers) لضمان سلامة هيكل ملف الـ CSV
        if (ob_get_level()) ob_end_clean();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // دعم اللغة العربية في برامج الجداول (BOM)
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // عناوين الأعمدة بشكل منظم وواضح للمستخدم النهائي
        fputcsv($output, ['رقم الموعد', 'اسم المريض', 'اسم الطبيب', 'التخصص', 'التاريخ', 'الوقت', 'الحالة', 'سبب الزيارة']);

        // ترتيب البيانات داخل الملف
        foreach ($appointments as $row) {
            // ترجمة مسميات الحالة لتكون مفهومة في التقرير الإداري
            $statusAr = $row['status'];
            if ($statusAr == 'completed') $statusAr = 'مكتمل';
            if ($statusAr == 'cancelled') $statusAr = 'ملغي';
            if ($statusAr == 'confirmed') $statusAr = 'مؤكد';
            if ($statusAr == 'pending') $statusAr = 'قيد الانتظار';

            fputcsv($output, [
                $row['id'],
                $row['patient_name'],
                $row['doctor_name'],
                $row['specialization'] ?? 'غير محدد',
                $row['appt_date'],
                $row['appt_time'],
                $statusAr,
                $row['reason'] ?? 'لا يوجد'
            ]);
        }

        fclose($output);
        exit;
    }
}