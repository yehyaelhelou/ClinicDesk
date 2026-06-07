<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin', 'doctor');
$pageTitle = "الملف المهني للطبيب";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>تحديث الملف المهني</h1></section>
    <section class="content">
        <div class="card card-success">
            <div class="card-header"><h3 class="card-title">البيانات الطبية</h3></div>
            <form action="index.php?page=doctors&action=update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                <input type="hidden" name="doctor_id" value="<?= $doctor['id'] ?>">
                <input type="hidden" name="user_id" value="<?= $doctor['user_id'] ?>">
                <div class="card-body">
                    <div class="form-group">
                        <label>التخصص</label>
                        <select name="specialization_id" class="custom-select" required>
                            <?php foreach ($specializations as $spec): ?>
                                <option value="<?= $spec['id'] ?>" <?= ($spec['id'] == $doctor['specialization_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($spec['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>أيام التواجد</label><br>
                        <?php 
                        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']; 
                        foreach($days as $day): 
                        ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="available_days[]" value="<?= $day ?>" 
                                    <?= in_array($day, $available_days) ? 'checked' : '' ?>>
                                <label class="form-check-label"><?= $day ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="form-group">
                        <label>رسوم الكشفية ($)</label>
                        <input type="number" step="0.01" name="consultation_fee" class="form-control" value="<?= htmlspecialchars($doctor['consultation_fee']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>نبذة (Bio)</label>
                        <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($doctor['bio']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>الصورة الشخصية</label>
                        <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-input" accept="image/png, image/jpeg">
                            <label class="custom-file-label">اختر صورة (JPG/PNG max 1MB)</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">تحديث البيانات</button>
                </div>
            </form>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>