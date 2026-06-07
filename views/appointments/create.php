<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('patient');
$pageTitle = "حجز موعد";
require_once __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../partials/navbar.php'; require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <section class="content-header"><h1>حجز موعد جديد</h1></section>
    <section class="content">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">اختر الطبيب والوقت المناسب</h3></div>
            <form action="index.php?page=appointments&action=book" method="POST">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                <div class="card-body">
                    <div class="form-group">
                        <label>اختر الطبيب</label>
                        <select name="doctor_id" id="doctor_id" class="custom-select" required>
                            <option value="" disabled selected>-- يرجى اختيار الطبيب --</option>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?= $d['id'] ?>">د. <?= htmlspecialchars($d['name']) ?> - <?= htmlspecialchars($d['specialization_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>تاريخ الموعد</label>
                        <input type="date" name="appt_date" id="appt_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>الوقت</label>
                        <!-- سيتم تفريغ وملء هذه القائمة بواسطة الجافاسكربت -->
                        <select name="appt_time" id="appt_time" class="custom-select" required>
                            <option value="" disabled selected>-- يرجى تحديد الطبيب والتاريخ أولاً --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>سبب الزيارة (اختياري)</label>
                        <textarea name="reason" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" id="submit_btn" class="btn btn-primary" disabled>تأكيد الحجز</button>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- الجافاسكربت لجلب الأوقات المحجوزة وتلوينها -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('appt_date');
    const timeSelect = document.getElementById('appt_time');
    const submitBtn = document.getElementById('submit_btn');

    // قائمة بأوقات دوام العيادة المتاحة
    const allTimeSlots = [
        { val: "09:00:00", label: "09:00 صباحاً" },
        { val: "10:00:00", label: "10:00 صباحاً" },
        { val: "11:00:00", label: "11:00 صباحاً" },
        { val: "12:00:00", label: "12:00 ظهراً" },
        { val: "13:00:00", label: "01:00 ظهراً" }
    ];

    function fetchBookedSlots() {
        const doctorId = doctorSelect.value;
        const date = dateInput.value;

        // إذا لم يتم تحديد الطبيب والتاريخ، أوقف التنفيذ
        if (!doctorId || !date) {
            timeSelect.innerHTML = '<option value="" disabled selected>-- يرجى تحديد الطبيب والتاريخ أولاً --</option>';
            submitBtn.disabled = true;
            return;
        }

        // إظهار حالة التحميل
        timeSelect.innerHTML = '<option value="" disabled selected>جاري فحص المواعيد المتاحة...</option>';
        submitBtn.disabled = true;

        // الاتصال بالخادم لجلب المواعيد المحجوزة
        fetch(`index.php?page=appointments&action=getBookedSlots&doctor_id=${doctorId}&date=${date}`)
            .then(response => response.json())
            .then(bookedTimes => {
                timeSelect.innerHTML = '<option value="" disabled selected>-- اختر الوقت المناسب --</option>';
                let hasAvailableSlots = false;

                allTimeSlots.forEach(slot => {
                    const isBooked = bookedTimes.includes(slot.val);
                    const option = document.createElement('option');
                    
                    option.value = slot.val;
                    
                    if (isBooked) {
                        option.textContent = slot.label + ' (محجوز مسبقاً)';
                        option.disabled = true;
                        option.style.color = 'red';
                        option.style.backgroundColor = '#ffe6e6'; // خلفية حمراء باهتة
                    } else {
                        option.textContent = slot.label;
                        option.style.color = 'green';
                        option.style.fontWeight = 'bold';
                        hasAvailableSlots = true;
                    }
                    
                    timeSelect.appendChild(option);
                });

                // تفعيل الزر إذا كانت هناك أوقات متاحة
                if (!hasAvailableSlots) {
                    timeSelect.innerHTML = '<option value="" disabled selected>عذراً، لا يوجد مواعيد متاحة في هذا اليوم.</option>';
                } else {
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error("Error fetching slots:", error);
                timeSelect.innerHTML = '<option value="" disabled selected>حدث خطأ في الاتصال. يرجى تحديث الصفحة.</option>';
            });
    }

    // تشغيل الدالة بمجرد تغيير الطبيب أو التاريخ
    doctorSelect.addEventListener('change', fetchBookedSlots);
    dateInput.addEventListener('change', fetchBookedSlots);
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>