<?php
if (isset($_SESSION['flash'])) {
    // تحديد نوع التنبيه (success, danger, warning, info)
    $type = $_SESSION['flash']['type'] ?? 'info';
    $message = $_SESSION['flash']['message'] ?? '';
    
    // تصحيح ألوان AdminLTE
    if ($type === 'error') $type = 'danger';

    echo '
    <div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
        ' . htmlspecialchars($message) . '
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    ';

    // مسح الرسالة بعد عرضها حتى لا تظهر مرة أخرى
    unset($_SESSION['flash']);
}
?>