<?php
$role = Auth::role();
$user = Auth::currentUser();
$currentPage = $_GET['page'] ?? 'dashboard';

// حل مشكلة مسار الصورة
$avatarName = $user['avatar'] ?? null;
if (!empty($avatarName)) {
    $avatarPath = dirname(__DIR__, 2) . '/public/uploads/avatars/' . $avatarName;
    if (file_exists($avatarPath)) {
        $imgSrc = BASE_URL . '/public/uploads/avatars/' . htmlspecialchars($avatarName);
    } else {
        $imgSrc = BASE_URL . '/public/assets/adminlte/dist/img/user2-160x160.jpg';
    }
} else {
    $imgSrc = BASE_URL . '/public/assets/adminlte/dist/img/user2-160x160.jpg';
}
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php?page=dashboard" class="brand-link">
        <img src="/ClinicDesk/public/assets/adminlte/dist/img/AdminLTELogo.png" alt="ClinicDesk Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Clinic Desk</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= $imgSrc ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    <?= htmlspecialchars($user['name']) ?>
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="index.php?page=dashboard" class="nav-link <?= ($currentPage === 'dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>لوحة التحكم</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?page=appointments" class="nav-link <?= ($currentPage === 'appointments') ? 'active' : '' ?>">
                        <i class="nav-icon far fa-calendar-check"></i>
                        <p>المواعيد</p>
                    </a>
                </li>

                <?php if ($role === 'doctor' || $role === 'patient'): ?>
                    <li class="nav-item">
                        <a href="index.php?page=prescriptions" class="nav-link <?= ($currentPage === 'prescriptions') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-prescription"></i>
                            <p>الوصفات الطبية</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'doctor'): ?>
                    <li class="nav-item">
                        <a href="index.php?page=doctors&action=edit&id=<?= $user['id'] ?>" class="nav-link <?= ($currentPage === 'doctors') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>الملف المهني</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <li class="nav-header">إدارة النظام</li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=users" class="nav-link <?= ($currentPage === 'users') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>إدارة المستخدمين</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=doctors" class="nav-link <?= ($currentPage === 'doctors') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-stethoscope"></i>
                            <p>إدارة الأطباء</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=specializations" class="nav-link <?= ($currentPage === 'specializations') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>إدارة التخصصات</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=reports" class="nav-link <?= ($currentPage === 'reports') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>التقارير</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item mt-4 border-top pt-2">
                    <form action="index.php?page=auth&action=logout" method="POST" class="m-0 p-0">
                        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                        <button type="submit" class="nav-link btn btn-link w-100 text-right" style="color: #c2c7d0;">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>تسجيل الخروج</p>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>