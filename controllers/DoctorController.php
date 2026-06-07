<?php
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class DoctorController {
    private $doctorModel;
    private $specializationModel;
    private $userModel;

    public function __construct() {
        Auth::requireRole('admin', 'doctor');
        $this->doctorModel = new DoctorModel();
        $this->specializationModel = new SpecializationModel();
        $this->userModel = new UserModel();
    }

    public function index() {
        Auth::requireRole('admin');
        $doctors = $this->doctorModel->getAll();
        require_once __DIR__ . '/../views/doctors/index.php';
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $user = Auth::currentUser();

        if (Auth::role() === 'doctor' && $user['id'] !== $id) {
            redirect('?page=errors&action=403');
        }

        $doctor = $this->doctorModel->findByUserId($id);
        $specializations = $this->specializationModel->getAll();
        
        if (!$doctor) {
            $defaultSpecId = $specializations[0]['id'] ?? 1;
            $this->doctorModel->create([
                'user_id' => $id,
                'specialization_id' => $defaultSpecId,
                'bio' => '',
                'consultation_fee' => 0.00,
                'available_days' => 'Sun,Mon,Tue,Wed,Thu'
            ]);
            $doctor = $this->doctorModel->findByUserId($id);
        }

        $available_days = explode(',', $doctor['available_days'] ?? '');
        require_once __DIR__ . '/../views/doctors/edit.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            redirect('?page=dashboard');
        }

        $doctorId = (int)$_POST['doctor_id'];
        $userId = (int)$_POST['user_id'];
        
        $daysArray = $_POST['available_days'] ?? [];
        $allowedDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $cleanDays = array_intersect($daysArray, $allowedDays);
        $available_days_str = implode(',', $cleanDays);

        $data = [
            'specialization_id' => (int)$_POST['specialization_id'],
            'bio' => sanitize($_POST['bio']),
            'consultation_fee' => (float)$_POST['consultation_fee'],
            'available_days' => $available_days_str
        ];

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['photo'];
            
            if ($file['size'] > 1048576) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'حجم الصورة يتجاوز 1 ميجابايت.'];
                redirect("?page=doctors&action=edit&id=" . $userId);
            }

            $imageInfo = getimagesize($file['tmp_name']);
            if ($imageInfo === false || !in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG])) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'صيغة الصورة غير صالحة. مسموح فقط بـ JPG/PNG.'];
                redirect("?page=doctors&action=edit&id=" . $userId);
            }

            $extension = image_type_to_extension($imageInfo[2]);
            $fileName = 'avatar_doc_' . $doctorId . '_' . time() . $extension;
            
            $uploadDir = AVATAR_DIR;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $uploadPath = $uploadDir . $fileName;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true); 
            }
            
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $this->userModel->updateAvatar($userId, $fileName);
                
                // تحديث الصورة في الجلسة الحالية
                if (Auth::currentUser()['id'] == $userId) {
                    $_SESSION['user']['avatar'] = $fileName;
                }
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => 'حدث خطأ في الخادم أثناء حفظ الصورة.'];
                redirect("?page=doctors&action=edit&id=" . $userId);
            }
        }

        $this->doctorModel->update($doctorId, $data);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'تم تحديث الملف المهني بنجاح.'];
        redirect("?page=doctors&action=edit&id=" . $userId);
    }
}