<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('patient', 'doctor', 'admin');
$pageTitle = "تفاصيل الوصفة الطبية";
require_once __DIR__ . '/../partials/header.php'; 
require_once __DIR__ . '/../partials/navbar.php'; 
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>تفاصيل الوصفة الطبية</h1></section>
    <section class="content">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">التشخيص والأدوية الموصوفة</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">تاريخ الموعد</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($prescription['appt_date'] ?? '') ?></dd>
                    
                    <dt class="col-sm-3">الطبيب المعالج</dt>
                    <dd class="col-sm-9">د. <?= htmlspecialchars($prescription['doctor_name'] ?? '') ?></dd>
                    
                    <dt class="col-sm-3 mt-3">التشخيص (Diagnosis)</dt>
                    <dd class="col-sm-9 mt-3">
                        <div class="bg-light p-3 border rounded">
                            <?= nl2br(htmlspecialchars($prescription['diagnosis'] ?? '')) ?>
                        </div>
                    </dd>
                    
                    <dt class="col-sm-3 mt-3">الأدوية الموصوفة</dt>
                    <dd class="col-sm-9 mt-3">
                        <div class="bg-light p-3 border rounded">
                            <?= nl2br(htmlspecialchars($prescription['medications'] ?? '')) ?>
                        </div>
                    </dd>
                    
                    <?php if(!empty($prescription['notes'])): ?>
                    <dt class="col-sm-3 mt-3">ملاحظات إضافية</dt>
                    <dd class="col-sm-9 mt-3"><?= nl2br(htmlspecialchars($prescription['notes'])) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
            <div class="card-footer">
                <?php if(!empty($prescription['file_path'])): ?>
                    <a href="index.php?page=prescriptions&action=download&id=<?= $prescription['appointment_id'] ?>" class="btn btn-success btn-lg">
                        <i class="fas fa-download"></i> تحميل النسخة المرفقة (PDF)
                    </a>
                <?php else: ?>
                    <span class="text-muted">لم يقم الطبيب بإرفاق ملف PDF لهذه الوصفة.</span>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>