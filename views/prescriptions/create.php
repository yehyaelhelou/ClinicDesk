<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('doctor');
$pageTitle = "إصدار وصفة طبية";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>وصفة طبية جديدة</h1></section>
    <section class="content">
        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">تفاصيل التشخيص والأدوية</h3></div>
            <form action="index.php?page=prescriptions&action=store" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($_GET['appt_id']) ?>">
                <div class="card-body">
                    <div class="form-group">
                        <label>التشخيص (Diagnosis)</label>
                        <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>الأدوية (Medications)</label>
                        <textarea name="medications" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>ملاحظات إضافية (اختياري)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>إرفاق ملف PDF للوصفة الممسوحة (اختياري)</label>
                        <div class="custom-file">
                            <input type="file" name="prescription_file" class="custom-file-input" accept="application/pdf">
                            <label class="custom-file-label">اختر ملف PDF</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">حفظ الوصفة</button>
                </div>
            </form>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>