<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');
$pageTitle = "التقارير الشاملة";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>تقارير المواعيد والنظام</h1></section>
    <section class="content">
        <div class="card card-info">
            <div class="card-header"><h3 class="card-title">توليد التقرير</h3></div>
            <form action="index.php" method="GET">
                <input type="hidden" name="page" value="reports">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>من تاريخ</label>
                                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_GET['start_date'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>إلى تاريخ</label>
                                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($_GET['end_date'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>الحالة</label>
                                <select name="status" class="custom-select">
                                    <option value="all">الكل</option>
                                    <option value="completed">مكتمل</option>
                                    <option value="cancelled">ملغي</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mt-4 pt-2">
                            <button type="submit" class="btn btn-info"><i class="fas fa-filter"></i> عرض التقرير</button>
                            <?php if (!empty($appointments)): ?>
                                <a href="<?= $_SERVER['REQUEST_URI'] ?>&export=csv" class="btn btn-success"><i class="fas fa-file-csv"></i> تصدير CSV</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($appointments)): ?>
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-striped">
                    <thead><tr><th>ID</th><th>المريض</th><th>الطبيب</th><th>التاريخ</th><th>الحالة</th></tr></thead>
                    <tbody>
                        <?php foreach ($appointments as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                            <td><?= $row['appt_date'] ?></td>
                            <td><?= ucfirst($row['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>