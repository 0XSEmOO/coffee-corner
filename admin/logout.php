<?php
// خروج المدير: نحذف رقم المستخدم من الجلسة ونعود لصفحة الدخول
require_once __DIR__ . '/../includes/app.php';
unset($_SESSION['user_id']);       // إلغاء تسجيل الدخول
session_regenerate_id(true);       // تجديد رقم الجلسة
redirect('admin/login.php');
