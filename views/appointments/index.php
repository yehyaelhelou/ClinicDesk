<?php
require_once __DIR__ . '/../../core/Auth.php';
$pageTitle = "إدارة المواعيد";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>المواعيد</h1></div>
                <?php if (Auth::role() === 'patient'): ?>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=appointments&action=create" class="btn btn-primary">حجز موعد جديد</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <div class="card">
            <div class="card-header">
                <!-- نموذج الفلترة الشامل -->
                <form action="index.php" method="GET" class="form-inline">
                    <input type="hidden" name="page" value="appointments">
                    
                    <?php if (Auth::role() === 'admin'): ?>
                        <select name="doctor_id" class="form-control form-control-sm mr-2 mb-2">
                            <option value="0">جميع الأطباء</option>
                            <?php foreach($doctors as $d): ?>
                                <option value="<?= $d['id'] ?>" <?= (($_GET['doctor_id']??0) == $d['id']) ? 'selected' : '' ?>>د. <?= htmlspecialchars($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>

                    <input type="date" name="start_date" class="form-control form-control-sm mr-2 mb-2" value="<?= htmlspecialchars($_GET['start_date'] ?? '') ?>" title="من تاريخ">
                    <input type="date" name="end_date" class="form-control form-control-sm mr-2 mb-2" value="<?= htmlspecialchars($_GET['end_date'] ?? '') ?>" title="إلى تاريخ">

                    <select name="status" class="form-control form-control-sm mr-2 mb-2">
                        <option value="all" <?= (($_GET['status']??'') == 'all') ? 'selected' : '' ?>>جميع الحالات</option>
                        <option value="pending" <?= (($_GET['status']??'') == 'pending') ? 'selected' : '' ?>>قيد الانتظار</option>
                        <option value="confirmed" <?= (($_GET['status']??'') == 'confirmed') ? 'selected' : '' ?>>مؤكد</option>
                        <option value="completed" <?= (($_GET['status']??'') == 'completed') ? 'selected' : '' ?>>مكتمل</option>
                        <option value="cancelled" <?= (($_GET['status']??'') == 'cancelled') ? 'selected' : '' ?>>ملغي</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-default mb-2"><i class="fas fa-search"></i> بحث وفلترة</button>
                </form>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap table-bordered">
                    <thead>
                        <tr>
                            <th>التاريخ</th><th>الوقت</th><th>المريض</th><th>الطبيب</th><th>التخصص</th><th>الحالة</th><th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($appointments)): ?>
                            <tr><td colspan="7" class="text-center">لا توجد مواعيد مطابقة للبحث.</td></tr>
                        <?php else: ?>
                            <?php foreach ($appointments as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars($appt['appt_date']) ?></td>
                                <td><?= htmlspecialchars($appt['appt_time']) ?></td>
                                <td><?= htmlspecialchars($appt['patient_name']) ?></td>
                                <td>د. <?= htmlspecialchars($appt['doctor_name']) ?></td>
                                <td><?= htmlspecialchars($appt['specialization'] ?? 'غير محدد') ?></td>
                                <td>
                                    <?php
                                    $badge = 'warning';
                                    if($appt['status'] == 'confirmed') $badge = 'info';
                                    if($appt['status'] == 'completed') $badge = 'success';
                                    if($appt['status'] == 'cancelled') $badge = 'danger';
                                    
                                    $statusAr = $appt['status'];
                                    if ($statusAr == 'completed') $statusAr = 'مكتمل';
                                    if ($statusAr == 'cancelled') $statusAr = 'ملغي';
                                    if ($statusAr == 'confirmed') $statusAr = 'مؤكد';
                                    if ($statusAr == 'pending') $statusAr = 'قيد الانتظار';
                                    ?>
                                    <span class="badge badge-<?= $badge ?>"><?= $statusAr ?></span>
                                </td>
                                <td>
                                    <a href="index.php?page=appointments&action=details&id=<?= $appt['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i> التفاصيل</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- تذييل الجدول للترقيم -->
            <div class="card-footer clearfix">
                <?php require __DIR__ . '/../partials/pagination.php'; ?>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>