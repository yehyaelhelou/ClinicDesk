<?php
// تأكد من تحميل الكلاسات اللازمة
require_once __DIR__ . '/../../core/CSRF.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Clinic Desk | تسجيل الدخول</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/dist/css/bootstrap-rtl.min.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/adminlte/dist/css/custom.css">
  <link rel="stylesheet" href="/ClinicDesk/public/assets/css/style.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="/ClinicDesk/index.php"><b>Clinic</b>Desk</a>
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">قم بتسجيل الدخول لبدء الجلسة</p>

      <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

      <form action="/ClinicDesk/index.php?page=auth&action=authenticate" method="post">
        
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control text-left" placeholder="البريد الإلكتروني" dir="ltr" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control text-left" placeholder="كلمة المرور" dir="ltr" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember">
              <label for="remember">تذكرني</label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block btn-flat">دخول</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="/ClinicDesk/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="/ClinicDesk/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/ClinicDesk/public/assets/adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>