<?php
define('APP_NAME', 'ClinicDesk');
define('BASE_URL', 'http://localhost/clinicdesk'); // غيّره حسب إعدادك
define('ITEMS_PER_PAGE', 10);
define('UPLOAD_MAX_SIZE', 3145728); // 3 MB

// ثوابت مسارات رفع الملفات (للاستخدام الموحد)
define('UPLOAD_DIR', dirname(__DIR__) . '/public/uploads/');

define('AVATAR_DIR', UPLOAD_DIR . 'avatars/');
define('PRESCRIPTIONS_DIR', UPLOAD_DIR . 'prescriptions/');
define('DOCTOR_PHOTOS_DIR', UPLOAD_DIR . 'doctor_photos/');

// عناوين URL المقابلة
define('AVATAR_URL', BASE_URL . '/public/uploads/avatars/');
define('PRESCRIPTIONS_URL', BASE_URL . '/public/uploads/prescriptions/');