<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "إدارة المستخدمين";
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>المستخدمين</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=users&action=create" class="btn btn-primary">إضافة مستخدم جديد</a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-header"><h3 class="card-title">قائمة مستخدمي النظام</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الدور</th><th>الحالة</th><th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge badge-info"><?= ucfirst($u['role']) ?></span></td>
                            <td>
                                <?= $u['is_active'] ? '<span class="badge badge-success">نشط</span>' : '<span class="badge badge-danger">موقوف</span>' ?>
                            </td>
                            <td>
                                <a href="index.php?page=users&action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> تعديل</a>
                                <?php if ($u['id'] !== Auth::currentUser()['id']): ?>
                                <form action="index.php?page=users&action=toggle" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $u['is_active'] ? 'btn-danger' : 'btn-success' ?>">
                                        <?= $u['is_active'] ? 'إيقاف' : 'تفعيل' ?>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
<div class="card-footer clearfix">
                <?php require __DIR__ . '/../partials/pagination.php'; ?>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>