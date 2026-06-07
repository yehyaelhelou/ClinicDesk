<?php
require_once __DIR__ . '/../models/SpecializationModel.php';

class SpecializationController {
    private $specModel;

    public function __construct() {
        Auth::requireRole('admin'); // حماية: للمدير فقط
        $this->specModel = new SpecializationModel();
    }

    // عرض القائمة (GET)
    public function index() {
        $specializations = $this->specModel->getAll();
        require_once __DIR__ . '/../views/specializations/index.php';
    }

    // عرض فورم الإضافة (GET)
    public function create() {
        require_once __DIR__ . '/../views/specializations/create.php';
    }

    // حفظ تخصص جديد (POST)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=specializations');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'رمز الحماية غير صالح.'];
            redirect('?page=specializations&action=create');
        }

        $name = sanitize($_POST['name'] ?? '');

        if (empty($name)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'اسم التخصص مطلوب.'];
            redirect('?page=specializations&action=create');
        }

        try {
            $this->specModel->create($name);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم إضافة التخصص بنجاح.'];
            redirect('?page=specializations');
        } catch (Exception $e) {
            // سيفشل إذا كان الاسم موجوداً مسبقاً بسبب قيد UNIQUE
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'هذا التخصص مسجل مسبقاً.'];
            redirect('?page=specializations&action=create');
        }
    }

    // حذف تخصص (POST)
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $id = (int)$_POST['id'];

            // التحقق من الأمان: هل هناك أطباء بهذا التخصص؟
            if (!$this->specModel->isSafeToDelete($id)) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'لا يمكن حذف هذا التخصص لوجود أطباء مسجلين به. يرجى نقل الأطباء لتخصص آخر أولاً.'];
            } else {
                $this->specModel->delete($id);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم حذف التخصص بنجاح.'];
            }
        }
        redirect('?page=specializations');
    }
}