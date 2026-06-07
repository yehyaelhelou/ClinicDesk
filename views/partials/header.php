<?php
// تأكد أن BASE_URL معرفة في config/config.php
$base_url = defined('BASE_URL') ? BASE_URL : '/ClinicDesk';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= htmlspecialchars($pageTitle ?? 'Clinic Desk') ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
  
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/dist/css/bootstrap-rtl.min.css">
  
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/plugins/summernote/summernote-bs4.css">
  
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/adminlte/dist/css/custom.css">
  <link rel="stylesheet" href="<?= $base_url ?>/public/assets/css/style.css">
  
  <link href="<?= $base_url ?>/public/assets/adminlte/plugins/google-fonts/source-sans-pro.css" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">