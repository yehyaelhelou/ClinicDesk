<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "إدارة التخصصات";
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>التخصصات الطبية</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=specializations&action=create" class="btn btn-primary">إضافة تخصص جديد</a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <div class="card">
            <div class="card-header"><h3 class="card-title">قائمة التخصصات المتاحة</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th>اسم التخصص</th>
                            <th style="width: 20%;">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($specializations)): ?>
                            <?php foreach ($specializations as $spec): ?>
                            <tr>
                                <td><?= $spec['id'] ?></td>
                                <td><?= htmlspecialchars($spec['name']) ?></td>
                                <td>
                                    <!-- فورم الحذف مع زر تأكيد -->
                                    <form action="index.php?page=specializations&action=delete" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا التخصص؟');">
                                        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                        <input type="hidden" name="id" value="<?= $spec['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> حذف</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center">لا توجد تخصصات مسجلة.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>