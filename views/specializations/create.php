<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "إضافة تخصص";
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>إضافة تخصص طبي جديد</h1></section>
    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">بيانات التخصص</h3></div>
            <form action="index.php?page=specializations&action=store" method="POST">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                <div class="card-body">
                    <div class="form-group">
                        <label>اسم التخصص (باللغة الإنجليزية أو العربية)</label>
                        <input type="text" name="name" class="form-control" placeholder="مثال: طب الأطفال، Cardiology" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">حفظ التخصص</button>
                    <a href="index.php?page=specializations" class="btn btn-default float-right">إلغاء</a>
                </div>
            </form>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>