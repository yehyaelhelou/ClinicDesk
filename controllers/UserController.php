<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Paginator.php';

class UserController {
    private $userModel;

    public function __construct() {
        Auth::requireRole('admin'); // حماية كاملة: مسموح للمدير فقط
        $this->userModel = new UserModel();
    }

    // 1. عرض القائمة (GET)
    public function index() {
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $roleFilter = $_GET['role'] ?? '';
        
        $totalItems = $this->userModel->countAll($roleFilter);
        
        // إنشاء كائن الترقيم
        $paginator = new Paginator($totalItems, ITEMS_PER_PAGE, $page);
        $currentPage = $page; // تعريف المتغير ليستخدمه الـ View
        
        // البيانات الجاهزة للـ View
        $users = $this->userModel->getAllPaginated($page, $roleFilter);
        
        require_once __DIR__ . '/../views/users/index.php';
    }

    // 2. عرض فورم الإنشاء (GET)
    public function create() {
        require_once __DIR__ . '/../views/users/create.php';
    }

    // 3. حفظ المستخدم الجديد (POST)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=users');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'رمز الحماية غير صالح.'];
            redirect('?page=users&action=create');
        }

        $data = [
            'name' => sanitize($_POST['name']),
            'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
            'role' => $_POST['role'],
            'phone' => sanitize($_POST['phone'])
        ];

        try {
            $this->userModel->create($data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم إضافة المستخدم بنجاح.'];
            redirect('?page=users');
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'خطأ: قد يكون البريد الإلكتروني مسجلاً مسبقاً لحساب آخر.'];
            redirect('?page=users&action=create');
        }
    }

    // 4. عرض فورم التعديل (GET)
    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $editUser = $this->userModel->findById($id);

        if (!$editUser) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'المستخدم غير موجود.'];
            redirect('?page=users');
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    // 5. معالجة تحديث البيانات (POST)
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=users');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'رمز الحماية غير صالح.'];
            redirect('?page=users');
        }

        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name']);
        $phone = sanitize($_POST['phone']);
        $isActive = (int)$_POST['is_active'];

        // منع المدير من إيقاف حسابه الشخصي
        if ($id === Auth::currentUser()['id'] && $isActive === 0) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'لا يمكنك إيقاف حسابك الشخصي.'];
            $isActive = 1; 
        }

        $this->userModel->updateProfileAndStatus($id, $name, $phone, $isActive);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم تحديث بيانات المستخدم بنجاح.'];
        redirect('?page=users');
    }

    // 6. تغيير حالة التفعيل من زر الجدول (POST)
    public function toggle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $id = (int)$_POST['id'];
            if ($id !== Auth::currentUser()['id']) {
                $this->userModel->toggleActive($id);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم تغيير حالة حساب المستخدم.'];
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'لا يمكنك إيقاف حسابك الشخصي.'];
            }
        }
        redirect('?page=users');
    }
}