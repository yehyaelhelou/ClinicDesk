<?php
// إرسال كود الحالة 403 للمتصفح
http_response_code(403);

$pageTitle = "خطأ 403 | وصول مرفوض";

// استدعاء أجزاء القالب
require_once __DIR__ . "/../partials/header.php";
require_once __DIR__ . "/../partials/navbar.php";
require_once __DIR__ . "/../partials/sidebar.php";
?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>خطأ 403</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/ClinicDesk/index.php">الرئيسية</a></li>
              <li class="breadcrumb-item active">وصول مرفوض</li>
            </ol>
          </div>
        </div>
      </div></section>

    <section class="content">
      <div class="error-page">
        <h2 class="headline text-danger"> 403</h2>

        <div class="error-content pt-4">
          <h3><i class="fas fa-ban text-danger"></i> عذراً! لا تملك الصلاحيات الكافية.</h3>

          <p>
            أنت تحاول الوصول إلى صفحة أو تنفيذ إجراء غير مصرح لك به بناءً على صلاحيات حسابك.
            يرجى <a href="/ClinicDesk/index.php">العودة إلى لوحة التحكم</a> أو التواصل مع مدير النظام.
          </p>
        </div>
        </div>
      </section>
    </div>
  <?php 
// استدعاء التذييل
require_once __DIR__ . "/../partials/footer.php"; 
?>