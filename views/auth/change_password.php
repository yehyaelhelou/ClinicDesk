<?php
// تأكد من تحميل الكلاسات اللازمة
require_once __DIR__ . '/../../core/CSRF.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Clinic Desk | تغيير كلمة المرور</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/dist/css/bootstrap-rtl.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/css/style.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Clinic</b>Desk</a>
  </div>
  <div class="card card-warning">
    <div class="card-header text-center">
        <h3 class="card-title w-100">تأمين الحساب</h3>
    </div>
    <div class="card-body login-card-body">
      <p class="login-box-msg">يرجى تعيين كلمة مرور جديدة قوية وآمنة لحسابك.</p>

      <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

      <form action="/ClinicDesk/index.php?page=auth&action=updatePassword" method="post">
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

        <div class="input-group mb-3">
          <input type="password" name="new_password" class="form-control text-left" placeholder="كلمة المرور الجديدة" dir="ltr" required minlength="6">
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="password" name="confirm_password" class="form-control text-left" placeholder="تأكيد كلمة المرور" dir="ltr" required minlength="6">
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-warning btn-block">حفظ كلمة المرور</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="/ClinicDesk/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="/ClinicDesk/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>