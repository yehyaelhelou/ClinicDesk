<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // 1. عرض صفحة تسجيل الدخول (GET)
    public function login() {
        if (Auth::check()) {
            redirect('?page=dashboard');
        }
        
        // هنا يتم استدعاء الـ View فقط
        require_once __DIR__ . '/../views/auth/login.php';
    }

    // 2. معالجة طلب تسجيل الدخول (POST)
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=auth&action=login');

        // التحقق من CSRF
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'رمز الحماية (CSRF) غير صالح، يرجى المحاولة مجدداً.'];
            redirect('?page=auth&action=login');
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);

        // التحقق من صحة البيانات
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'];
            redirect('?page=auth&action=login');
        }

        // التحقق من حالة الحساب (موقوف أم نشط)
        if ($user['is_active'] == 0) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'تم إيقاف حسابك، يرجى مراجعة إدارة النظام.'];
            redirect('?page=auth&action=login');
        }

        // تسجيل الدخول وإنشاء الجلسة
        Auth::login($user);

        // === تحدي الدخول لأول مرة (First Login Challenge) ===
        if ($user['first_login'] == 1) {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'لدواعي أمنية، يرجى تعيين كلمة مرور جديدة لحسابك.'];
            redirect('?page=auth&action=changePassword');
        }

        // التوجيه الطبيعي إذا لم يكن هذا تسجيل الدخول الأول
        redirect('?page=dashboard');
    }

    // 3. عرض صفحة تغيير كلمة المرور الإجبارية (GET)
    public function changePassword() {
        if (!Auth::check()) {
            redirect('?page=auth&action=login');
        }
        
        // إذا كان قد غيرها بالفعل، نعيده للداشبورد لمنع الوصول العشوائي
        if (Auth::currentUser()['first_login'] == 0) {
            redirect('?page=dashboard');
        }

        $pageTitle = "تغيير كلمة المرور";
        require_once __DIR__ . '/../views/auth/change_password.php';
    }

    // 4. معالجة طلب تحديث كلمة المرور (POST)
    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::check()) {
            redirect('?page=auth&action=login');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'رمز الحماية غير صالح.'];
            redirect('?page=auth&action=changePassword');
        }

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // التحقق من قوة كلمة المرور
        if (empty($newPassword) || strlen($newPassword) < 6) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.'];
            redirect('?page=auth&action=changePassword');
        }

        // التحقق من التطابق
        if ($newPassword !== $confirmPassword) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'كلمتا المرور غير متطابقتين.'];
            redirect('?page=auth&action=changePassword');
        }

        // تشفير الكلمة الجديدة وتحديثها في قاعدة البيانات
        $userId = Auth::currentUser()['id'];
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        
        // الدالة updatePassword في UserModel تقوم تلقائياً بتحويل first_login إلى 0
        $this->userModel->updatePassword($userId, $hashedPassword);

        // تحديث الجلسة الحالية لكي لا يطلب منه تغييرها مرة أخرى
        $_SESSION['user']['first_login'] = 0;

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم تغيير كلمة المرور بنجاح، مرحباً بك في لوحة التحكم.'];
        redirect('?page=dashboard');
    }

    // 5. معالجة تسجيل الخروج (POST)
    public function logout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            Auth::logout();
        } else {
            redirect('?page=dashboard');
        }
    }
}