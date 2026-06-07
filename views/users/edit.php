<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "تعديل بيانات المستخدم";
require_once __DIR__ . '/../partials/header.php'; 
require_once __DIR__ . '/../partials/navbar.php'; 
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>تعديل بيانات المستخدم</h1>
        </div>
    </section>
    
    <section class="content">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">تحديث بيانات: <?= htmlspecialchars($editUser['name'] ?? 'المستخدم') ?></h3>
            </div>
            <form action="index.php?page=users&action=update" method="POST">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                <input type="hidden" name="id" value="<?= $editUser['id'] ?? '' ?>">
                
                <div class="card-body">
                    <div class="form-group">
                        <label>الاسم الكامل</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($editUser['name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>البريد الإلكتروني (للعرض فقط)</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($editUser['phone'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>حالة الحساب</label>
                        <select name="is_active" class="custom-select">
                            <option value="1" <?= (isset($editUser['is_active']) && $editUser['is_active'] == 1) ? 'selected' : '' ?>>نشط</option>
                            <option value="0" <?= (isset($editUser['is_active']) && $editUser['is_active'] == 0) ? 'selected' : '' ?>>موقوف</option>
                        </select>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">تحديث البيانات</button>
                    <a href="index.php?page=users" class="btn btn-default float-right">إلغاء</a>
                </div>
            </form>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>