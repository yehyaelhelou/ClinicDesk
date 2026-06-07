<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "الأطباء";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>الأطباء المسجلين</h1></section>
    <section class="content">
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-striped table-bordered">
                    <thead><tr><th>الاسم</th><th>التخصص</th><th>أيام العمل</th><th>إجراءات</th></tr></thead>
                    <tbody>
                        <?php foreach ($doctors as $doc): ?>
                        <tr>
                            <td><?= htmlspecialchars($doc['name']) ?></td>
                            <td><?= htmlspecialchars($doc['specialization_name']) ?></td>
                            <td><?= htmlspecialchars($doc['available_days']) ?></td>
                            <td>
<a href="index.php?page=doctors&action=edit&id=<?= $doc['user_id'] ?>" class="btn btn-sm btn-info">الملف المهني</a>                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>