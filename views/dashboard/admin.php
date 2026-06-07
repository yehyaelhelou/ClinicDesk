<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "لوحة تحكم الإدارة";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';

// حساب الأطباء والمرضى من المصفوفة
$totalDoctors = 0; $totalPatients = 0;
foreach($stats['users_by_role'] as $r) {
    if($r['role'] == 'doctor') $totalDoctors = $r['total'];
    if($r['role'] == 'patient') $totalPatients = $r['total'];
}
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid"><h1>لوحة التحكم <small class="text-muted" style="font-size: 60%;">نظرة عامة للإدارة</small></h1></div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner"><h3><?= $stats['total_users'] ?></h3><p>إجمالي المستخدمين</p></div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <a href="index.php?page=users" class="small-box-footer">إدارة المستخدمين <i class="fas fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner"><h3><?= $totalDoctors ?></h3><p>الأطباء المسجلين</p></div>
                    <div class="icon"><i class="fas fa-user-md"></i></div>
                    <a href="index.php?page=doctors" class="small-box-footer">إدارة الأطباء <i class="fas fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner"><h3><?= $totalPatients ?></h3><p>المرضى المسجلين</p></div>
                    <div class="icon"><i class="fas fa-user-injured"></i></div>
                    <a href="index.php?page=users&role=patient" class="small-box-footer">عرض المرضى <i class="fas fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner"><h3><?= $stats['appointments_today'] ?></h3><p>مواعيد اليوم</p></div>
                    <div class="icon"><i class="fas fa-calendar-check"></i></div>
                    <a href="index.php?page=appointments&start_date=<?= date('Y-m-d') ?>&end_date=<?= date('Y-m-d') ?>" class="small-box-footer">الذهاب للمواعيد <i class="fas fa-arrow-circle-left"></i></a>
                </div>
            </div>
        </div>
        
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">أحدث 5 مواعيد محجوزة في النظام</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped text-nowrap">
                    <thead><tr><th>التاريخ والوقت</th><th>المريض</th><th>الطبيب</th><th>الحالة</th></tr></thead>
                    <tbody>
                        <?php foreach($recentAppointments as $appt): ?>
                        <tr>
                            <td><?= $appt['appt_date'] ?> (<?= $appt['appt_time'] ?>)</td>
                            <td><?= htmlspecialchars($appt['patient_name']) ?></td>
                            <td>د. <?= htmlspecialchars($appt['doctor_name']) ?></td>
                            <td><span class="badge badge-info"><?= ucfirst($appt['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>