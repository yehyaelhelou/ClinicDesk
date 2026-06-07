<?php
require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php'; // ضروري لجلب بيانات الطبيب

class PrescriptionController {
    private $prescriptionModel;
    private $apptModel;
    private $doctorModel;

    public function __construct() {
        Auth::requireRole('admin', 'doctor', 'patient');
        $this->prescriptionModel = new PrescriptionModel();
        $this->apptModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    // 1. عرض قائمة الوصفات (للمريض)
    public function index() {
        $role = Auth::role();
        $user = Auth::currentUser();
        
        $prescriptions = [];
        if ($role === 'patient') {
            $prescriptions = $this->prescriptionModel->getByPatient($user['id']);
        } else {
            // توجيه الإدارة والأطباء لصفحة المواعيد لأنهم يديرون الوصفات من هناك
            $_SESSION['flash'] = ['type' => 'info', 'message' => 'يرجى استعراض الوصفات الطبية من خلال تفاصيل المواعيد.'];
            redirect('?page=appointments');
        }

        require_once __DIR__ . '/../views/prescriptions/index.php';
    }

    // 2. عرض فورم إضافة الوصفة للطبيب
    public function create() {
        Auth::requireRole('doctor');
        $apptId = (int)($_GET['appt_id'] ?? 0);
        $appointment = $this->apptModel->findById($apptId);

        if (!$appointment) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'الموعد غير موجود.'];
            redirect('?page=appointments');
        }

        // حماية الموارد: هل هذا هو الطبيب المعالج؟
        $doctorInfo = $this->doctorModel->findByUserId(Auth::currentUser()['id']);
        if (!$doctorInfo || $appointment['doctor_id'] != $doctorInfo['id']) {
            redirect('?page=errors&action=403');
        }

        // منطق العمل: الوصفة تصدر للموعد المكتمل فقط
        if ($appointment['status'] !== 'completed') {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'لا يمكن إصدار وصفة طبية إلا للمواعيد المكتملة.'];
            redirect('?page=appointments&action=details&id=' . $apptId);
        }

        // التأكد من عدم إصدار وصفة مسبقاً لنفس الموعد
        $existing = $this->prescriptionModel->findByAppointmentId($apptId);
        if ($existing) {
            $_SESSION['flash'] = ['type' => 'info', 'message' => 'تم إصدار وصفة مسبقاً لهذا الموعد.'];
            redirect('?page=prescriptions&action=show&id=' . $existing['id']);
        }

        require_once __DIR__ . '/../views/prescriptions/create.php';
    }

    // 3. عرض تفاصيل الوصفة
    public function show() {
        $id = (int)($_GET['id'] ?? 0);
        $prescription = $this->prescriptionModel->getDetailsById($id);

        if (!$prescription) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'الوصفة الطبية غير موجودة.'];
            redirect('?page=prescriptions');
        }

        require_once __DIR__ . '/../views/prescriptions/show.php';
    }

    // 4. حفظ الوصفة وإنشاء المجلد تلقائياً
    public function store() {
        Auth::requireRole('doctor');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $apptId = (int)$_POST['appointment_id'];
            $appointment = $this->apptModel->findById($apptId);
            $doctorInfo = $this->doctorModel->findByUserId(Auth::currentUser()['id']);

            // حماية الموارد: منع الاختراق عبر تغيير الـ ID في الفورم (Inspect Element)
            if (!$appointment || !$doctorInfo || $appointment['doctor_id'] != $doctorInfo['id']) {
                redirect('?page=errors&action=403');
            }

            $filePath = null;

            // الفحص الأمني لملف الوصفة وتأكيد الرفع الصحيح
            if (isset($_FILES['prescription_file']) && $_FILES['prescription_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['prescription_file'];
                
                if ($file['size'] > 3145728) { // 3 MB max
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'حجم الملف يتجاوز 3 ميجابايت.'];
                    redirect('?page=prescriptions&action=create&appt_id='.$apptId);
                }

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);

                if ($mimeType !== 'application/pdf') {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'مسموح فقط برفع ملفات PDF.'];
                    redirect('?page=prescriptions&action=create&appt_id='.$apptId);
                }

                $fileName = 'prescription_' . $apptId . '_' . time() . '.pdf';
                
                // التأكد من وجود المجلد وإنشائه تلقائياً إن لم يكن موجوداً
                $uploadDir = __DIR__ . '/../../public/uploads/prescriptions/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true); 
                }
                
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $filePath = $fileName;
                } else {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'حدث خطأ في الخادم أثناء حفظ الملف. يرجى التحقق من الصلاحيات.'];
                    redirect('?page=prescriptions&action=create&appt_id='.$apptId);
                }
            }

            $data = [
                'appointment_id' => $apptId,
                'diagnosis' => sanitize($_POST['diagnosis']),
                'medications' => sanitize($_POST['medications']),
                'notes' => sanitize($_POST['notes']),
                'file_path' => $filePath
            ];

            $this->prescriptionModel->create($data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم إصدار الوصفة الطبية بنجاح.'];
            redirect('?page=appointments&action=details&id=' . $apptId);
        }
    }

    // 5. تحميل الملف بأمان للمتصفح
    public function download() {
        $apptId = (int)($_GET['id'] ?? 0);
        $prescription = $this->prescriptionModel->findByAppointmentId($apptId);
        $appointment = $this->apptModel->findById($apptId);

        if (!$prescription || !$appointment || empty($prescription['file_path'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'الملف غير موجود.'];
            redirect('?page=appointments');
        }

        // التحقق من الملكية (Authorization)
        $user = Auth::currentUser();
        $role = Auth::role();
        $isOwner = false;

        if ($role === 'admin') {
            $isOwner = true;
        } elseif ($role === 'patient' && $appointment['patient_id'] == $user['id']) {
            $isOwner = true;
        } elseif ($role === 'doctor') {
            $doctorInfo = $this->doctorModel->findByUserId($user['id']);
            if ($doctorInfo && $appointment['doctor_id'] == $doctorInfo['id']) {
                $isOwner = true;
            }
        }

        if (!$isOwner) {
            redirect('?page=errors&action=403');
        }

        // ضخ الملف بأمان للمتصفح (Streaming)
        $fileFullPath = __DIR__ . '/../../public/uploads/prescriptions/' . $prescription['file_path'];
        
        if (file_exists($fileFullPath)) {
            // تفريغ أي نصوص سابقة (Buffers) لمنع تلف ملف الـ PDF
            if (ob_get_level()) ob_end_clean();
            
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="prescription_appt_' . $apptId . '.pdf"');
            header('Content-Length: ' . filesize($fileFullPath));
            readfile($fileFullPath);
            exit;
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'عذراً، الملف الفيزيائي مفقود من الخادم.'];
            redirect('?page=prescriptions');
        }
    }
}