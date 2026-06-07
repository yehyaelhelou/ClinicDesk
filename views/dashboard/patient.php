<?php 
$pageTitle = "لوحة تحكم المريض";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid"><h1>ملفي الطبي <small class="text-muted" style="font-size: 60%;">نظرة عامة</small></h1></div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline">
                    <div class="card-header"><h3 class="card-title">موعدك القادم</h3></div>
                    <div class="card-body">
                        <?php if (empty($nextAppointment)): ?>
                            <div class="text-center p-4">
                                <p class="text-muted lead mb-4">ليس لديك مواعيد قادمة.</p>
                                <a href="index.php?page=appointments&action=create" class="btn btn-primary btn-lg">
                                    <i class="fas fa-calendar-plus"></i> احجز موعداً الآن
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="row text-center">
                                <div class="col-md-4 border-left">
                                    <h4><i class="far fa-calendar-alt text-primary mb-2"></i></h4>
                                    <h5><?= formatDate($nextAppointment['appt_date']) ?></h5>
                                    <p class="text-muted"><?= formatTime($nextAppointment['appt_time']) ?></p>
                                </div>
                                <div class="col-md-4 border-left">
                                    <h4><i class="fas fa-user-md text-primary mb-2"></i></h4>
                                    <h5>د. <?= htmlspecialchars($nextAppointment['doctor_name']) ?></h5>
                                    <p class="text-muted"><?= htmlspecialchars($nextAppointment['specialization']) ?></p>
                                </div>
                                <div class="col-md-4 mt-3 mt-md-0">
                                    <a href="index.php?page=appointments&action=details&id=<?= $nextAppointment['id'] ?>" class="btn btn-primary btn-block mt-3">عرض تفاصيل الموعد</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box bg-light">
                    <span class="info-box-icon bg-info"><i class="far fa-clock"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">المواعيد الفعالة (بانتظار الكشف)</span>
                        <span class="info-box-number text-lg"><?= $stats['active'] ?></span>
                    </div>
                </div>
                <div class="info-box bg-light">
                    <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">الزيارات المكتملة</span>
                        <span class="info-box-number text-lg"><?= $stats['completed'] ?></span>
                    </div>
                </div>
                <div class="info-box bg-light">
                    <span class="info-box-icon bg-warning"><i class="fas fa-prescription"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">الوصفات الطبية الخاصة بك</span>
                        <span class="info-box-number text-lg"><?= $stats['prescriptions'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>