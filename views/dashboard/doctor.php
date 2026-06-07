<?php 
$pageTitle = "لوحة تحكم الطبيب";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid"><h1>مرحباً بك د. <?= htmlspecialchars(Auth::currentUser()['name']) ?></h1></div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="info-box bg-info">
                    <span class="info-box-icon"><i class="far fa-calendar-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">إجمالي مواعيد هذا الشهر</span>
                        <span class="info-box-number"><?= $stats['month_total'] ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box bg-warning">
                    <span class="info-box-icon"><i class="fas fa-hourglass-half"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">مواعيد بانتظار التأكيد</span>
                        <span class="info-box-number"><?= $stats['pending'] ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box bg-success">
                    <span class="info-box-icon"><i class="fas fa-check-double"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">إجمالي المواعيد المكتملة</span>
                        <span class="info-box-number"><?= $stats['completed'] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline">
                    <div class="card-header"><h3 class="card-title">جدول المراجعين لليوم (<?= date('Y-m-d') ?>)</h3></div>
                    <div class="card-body p-0">
                        <?php if (empty($todayAppointments)): ?>
                            <div class="p-4 text-center"><p class="text-muted lead mb-0">لا توجد مواعيد مجدولة لهذا اليوم.</p></div>
                        <?php else: ?>
                            <table class="table table-striped table-hover m-0">
                                <thead><tr><th>الوقت</th><th>اسم المريض</th><th>الحالة</th><th>إجراءات</th></tr></thead>
                                <tbody>
                                    <?php foreach($todayAppointments as $appt): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= formatTime($appt['appt_time']) ?></td>
                                        <td><?= htmlspecialchars($appt['patient_name']) ?></td>
                                        <td><span class="badge badge-primary"><?= ucfirst($appt['status']) ?></span></td>
                                        <td>
                                            <a href="index.php?page=appointments&action=details&id=<?= $appt['id'] ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> معاينة وتحديث
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">المواعيد القادمة</h3></div>
                    <div class="card-body p-0">
                        <ul class="products-list product-list-in-card pl-2 pr-2">
                            <?php foreach($upcomingAppointments as $up): ?>
                            <li class="item">
                                <div class="product-info ml-0">
                                    <span class="product-title"><?= htmlspecialchars($up['patient_name']) ?></span>
                                    <span class="product-description">
                                        <?= formatDate($up['appt_date']) ?> الساعة <?= formatTime($up['appt_time']) ?>
                                    </span>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>