<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin', 'doctor');
$pageTitle = "تفاصيل الموعد";
require_once __DIR__ . '/../partials/header.php'; 
require_once __DIR__ . '/../partials/navbar.php'; 
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>تفاصيل الموعد #<?= $appointment['id'] ?? '' ?></h1>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header"><h3 class="card-title">بيانات الحجز</h3></div>
                    <div class="card-body">
                        <p><strong>اسم المريض:</strong> <?= htmlspecialchars($appointment['patient_name'] ?? '') ?></p>
                        <p><strong>تاريخ الموعد:</strong> <?= htmlspecialchars($appointment['appt_date'] ?? '') ?></p>
                        <p><strong>وقت الموعد:</strong> <?= htmlspecialchars($appointment['appt_time'] ?? '') ?></p>
                        <p><strong>سبب الزيارة:</strong> <?= nl2br(htmlspecialchars($appointment['reason'] ?? 'لا يوجد')) ?></p>
                        <p><strong>الحالة الحالية:</strong> <span class="badge badge-primary"><?= htmlspecialchars($appointment['status'] ?? '') ?></span></p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-secondary">
                    <div class="card-header"><h3 class="card-title">إجراءات الطبيب / الإدارة</h3></div>
                    <form action="index.php?page=appointments&action=updateStatus" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                        <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?? '' ?>">
                        
                        <div class="card-body">
                            <div class="form-group">
                                <label>تغيير الحالة</label>
                                <select name="status" class="custom-select" id="statusSelect" required>
                                    <option value="pending" <?= ($appointment['status']=='pending')?'selected':'' ?>>قيد الانتظار (Pending)</option>
                                    <option value="confirmed" <?= ($appointment['status']=='confirmed')?'selected':'' ?>>مؤكد (Confirmed)</option>
                                    <option value="completed" <?= ($appointment['status']=='completed')?'selected':'' ?>>مكتمل (Completed)</option>
                                    <option value="cancelled" <?= ($appointment['status']=='cancelled')?'selected':'' ?>>ملغي (Cancelled)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>ملاحظات الطبيب (تظهر بعد الكشف)</label>
                                <textarea name="notes" class="form-control" rows="2"><?= htmlspecialchars($appointment['doctor_notes'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="form-group" id="cancelReasonDiv" style="display: none;">
                                <label class="text-danger">سبب الإلغاء (إلزامي للإلغاء)</label>
                                <textarea name="cancellation_reason" class="form-control" rows="2"><?= htmlspecialchars($appointment['cancellation_reason'] ?? '') ?></textarea>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <button type="submit" class="btn btn-secondary">حفظ التغييرات</button>
                        </div>
                    </form>
                </div>
                
                <?php if(isset($appointment['status']) && $appointment['status'] == 'completed'): ?>
                    <a href="index.php?page=prescriptions&action=create&appt_id=<?= $appointment['id'] ?>" class="btn btn-warning btn-block btn-lg">
                        <i class="fas fa-prescription"></i> إصدار وصفة طبية لهذا الموعد
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const statusSelect = document.getElementById('statusSelect');
        const cancelReasonDiv = document.getElementById('cancelReasonDiv');
        
        function toggleCancelReason() {
            if(statusSelect.value === 'cancelled') {
                cancelReasonDiv.style.display = 'block';
            } else {
                cancelReasonDiv.style.display = 'none';
            }
        }
        
        statusSelect.addEventListener('change', toggleCancelReason);
        toggleCancelReason(); // التشغيل عند تحميل الصفحة
    });
</script>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>