<?php
// تسجيل الخروج: نمسح الجلسة بالكامل ثم نعود للرئيسية
require_once __DIR__ . '/includes/app.php';

$_SESSION = [];                                  // تفريغ بيانات الجلسة
if (ini_get('session.use_cookies')) {            // حذف كوكي الجلسة من المتصفح
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();                               // إنهاء الجلسة

session_start();                                 // جلسة جديدة فقط لعرض رسالة الخروج
flash('success', 'Kamu sudah keluar. Sampai jumpa!');
redirect('index.php');
