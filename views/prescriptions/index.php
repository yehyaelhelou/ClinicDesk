<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('patient', 'doctor', 'admin');
$pageTitle = "قائمة الوصفات الطبية";
require_once __DIR__ . '/../partials/header.php'; 
require_once __DIR__ . '/../partials/navbar.php'; 
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>الوصفات الطبية الخاصة بك</h1></section>
    <section class="content">
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>تاريخ الموعد</th>
                            <th>اسم الطبيب</th>
                            <th>لمحة عن التشخيص</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($prescriptions)): ?>
                            <?php foreach ($prescriptions as $rx): ?>
                            <tr>
                                <td><?= htmlspecialchars($rx['appt_date'] ?? '') ?></td>
                                <td>د. <?= htmlspecialchars($rx['doctor_name'] ?? '') ?></td>
                                <td><?= htmlspecialchars(mb_substr($rx['diagnosis'], 0, 40)) ?>...</td>
                                <td>
                                    <a href="index.php?page=prescriptions&action=show&id=<?= $rx['id'] ?>" class="btn btn-sm btn-info">عرض التفاصيل</a>
                                    <?php if(!empty($rx['file_path'])): ?>
                                        <a href="index.php?page=prescriptions&action=download&id=<?= $rx['appointment_id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-file-pdf"></i> تحميل</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">لا توجد وصفات طبية حتى الآن.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>