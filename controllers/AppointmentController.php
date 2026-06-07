<?php
require_once __DIR__ . '/../models/AppointmentModel.php';
// استدعاء نموذج الطبيب لجلبه عند الحاجة
require_once __DIR__ . '/../models/DoctorModel.php'; 
require_once __DIR__ . '/../core/Paginator.php';

class AppointmentController {
    private $apptModel;
    private $doctorModel;

    public function __construct() {
        Auth::requireRole('admin', 'doctor', 'patient');
        $this->apptModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

// 1. عرض جدول المواعيد (مع الترقيم والفلترة)
    public function index() {
        $page = (int)($_GET['p'] ?? 1);
        $filters = [
            'status' => $_GET['status'] ?? 'all',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? '',
            'doctor_id' => (int)($_GET['doctor_id'] ?? 0)
        ];

        $role = Auth::role();
        $user = Auth::currentUser();
        $currentPage = $page; // لتمريره لملف pagination.php

        $totalItems = 0;
        $appointments = [];
        $doctors = []; // ستستخدم لفلتر الإدارة

        // التوجيه الديناميكي لجلب البيانات وحساب الإجمالي
        if ($role === 'patient') {
            $totalItems = $this->apptModel->countFiltered('patient', $user['id'], $filters);
            $appointments = $this->apptModel->getByPatient($user['id'], $page, $filters);
        } elseif ($role === 'doctor') {
            $doctorInfo = $this->doctorModel->findByUserId($user['id']);
            $doctorId = $doctorInfo['id'] ?? 0;
            $totalItems = $this->apptModel->countFiltered('doctor', $doctorId, $filters);
            $appointments = $this->apptModel->getByDoctor($doctorId, $page, $filters);
        } else {
            $totalItems = $this->apptModel->countFiltered('admin', 0, $filters);
            $appointments = $this->apptModel->getAll($page, $filters);
            $doctors = $this->doctorModel->getAll(); // جلب الأطباء لاستخدامهم في قائمة الفلترة للمدير
        }

        // إنشاء كائن الترقيم
        $paginator = new Paginator($totalItems, ITEMS_PER_PAGE, $page);

        require_once __DIR__ . '/../views/appointments/index.php';
    }

    // 2. معالجة طلب الحجز (POST) - مع إضافة حماية أيام الطبيب
    public function book() {
        Auth::requireRole('patient');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $doctorId = (int)$_POST['doctor_id'];
            $date = $_POST['appt_date'];
            $time = $_POST['appt_time'];

            // التحقق من أن التاريخ ليس في الماضي
            if (strtotime($date) < strtotime(date('Y-m-d'))) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'لا يمكنك الحجز في تاريخ ماضٍ.'];
                redirect('?page=appointments&action=create');
            }

            // (الجديد) التحقق من أن اليوم يقع ضمن أيام دوام الطبيب
            $dayOfWeek = date('D', strtotime($date)); // يرجع Sun, Mon ...
            $availableDays = $this->doctorModel->getAvailableDays($doctorId);
            
            if (!in_array($dayOfWeek, $availableDays)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'الطبيب لا يتواجد في هذا اليوم (' . $dayOfWeek . '). الرجاء اختيار يوم متاح.'];
                redirect('?page=appointments&action=create');
            }

            // التحقق من التعارض (Double-booking)
            if ($this->apptModel->hasConflict($doctorId, $date, $time)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'هذا الموعد محجوز مسبقاً، الرجاء اختيار وقت آخر.'];
                redirect('?page=appointments&action=create');
            }

            $data = [
                'patient_id' => Auth::currentUser()['id'],
                'doctor_id' => $doctorId,
                'appt_date' => $date,
                'appt_time' => $time,
                'reason' => sanitize($_POST['reason'])
            ];

            if ($this->apptModel->book($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم حجز الموعد بنجاح.'];
                redirect('?page=appointments');
            }
        }
    }

    // 2. عرض فورم حجز الموعد (كانت مفقودة)
    public function create() {
        Auth::requireRole('patient');
        
        // جلب قائمة الأطباء لملء قائمة الاختيار (Select) في واجهة الحجز
        $doctors = $this->doctorModel->getAll(); 
        
        require_once __DIR__ . '/../views/appointments/create.php';
    }


    // 4. عرض تفاصيل الموعد (كانت مفقودة)
    public function details() {
        $id = (int)($_GET['id'] ?? 0);
        $appointment = $this->apptModel->findById($id);

        if (!$appointment) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'الموعد المطلوب غير موجود.'];
            redirect('?page=appointments');
        }

        // الحماية وتأمين الموارد (Authorization Check)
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

        // طرد المستخدم إذا حاول فتح موعد لا يخصه
        if (!$isOwner) {
            redirect('?page=errors&action=403');
        }

        require_once __DIR__ . '/../views/appointments/details.php';
    }

    // 5. معالجة تحديث حالة الموعد (POST)
    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $id = (int)$_POST['appointment_id'];
            $newStatus = $_POST['status'];
            $notes = sanitize($_POST['notes'] ?? '');
            
            // معالجة تحدي "سبب الإلغاء"
            $cancelReason = sanitize($_POST['cancellation_reason'] ?? '');
            $cancelledBy = ($newStatus === 'cancelled') ? Auth::currentUser()['id'] : null;

            // المريض مسموح له فقط بإرسال طلب "إلغاء"
            if (Auth::role() === 'patient' && $newStatus !== 'cancelled') {
                redirect('?page=errors&action=403'); 
            }

            $this->apptModel->updateStatus($id, $newStatus, $notes, $cancelledBy, $cancelReason);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم تحديث حالة الموعد بنجاح.'];
            
            // إعادة التوجيه لصفحة التفاصيل ليرى المستخدم التحديث مباشرة
            redirect('?page=appointments&action=details&id=' . $id);
        }
    }

    // API لجلب الأوقات المحجوزة (تُستدعى عبر AJAX)
    public function getBookedSlots() {
        header('Content-Type: application/json');
        
        // يمكن للمريض فقط استدعاء هذا الرابط
        if (Auth::role() !== 'patient') {
            echo json_encode([]);
            exit;
        }

        $doctorId = (int)($_GET['doctor_id'] ?? 0);
        $date = $_GET['date'] ?? '';

        if (!$doctorId || empty($date)) {
            echo json_encode([]);
            exit;
        }

        $bookedTimes = $this->apptModel->getBookedTimes($doctorId, $date);
        echo json_encode($bookedTimes);
        exit;
    }
}