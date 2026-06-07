<?php
// إرسال كود الحالة 404 للمتصفح
http_response_code(404);

$pageTitle = "خطأ 404 | الصفحة غير موجودة";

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
            <h1>خطأ 404</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/ClinicDesk/index.php">الرئيسية</a></li>
              <li class="breadcrumb-item active">صفحة غير موجودة</li>
            </ol>
          </div>
        </div>
      </div></section>

    <section class="content">
      <div class="error-page">
        <h2 class="headline text-warning"> 404</h2>

        <div class="error-content pt-4">
          <h3><i class="fas fa-exclamation-triangle text-warning"></i> عذراً! الصفحة غير موجودة.</h3>

          <p>
            لم نتمكن من العثور على الصفحة التي تبحث عنها.
            ربما تم نقلها أو حذفها. يمكنك <a href="/ClinicDesk/index.php">العودة إلى لوحة التحكم</a>.
          </p>
        </div>
        </div>
      </section>
    </div>
  <?php 
// استدعاء التذييل
require_once __DIR__ . "/../partials/footer.php"; 
?>