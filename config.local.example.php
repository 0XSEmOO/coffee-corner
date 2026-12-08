<?php
/**
 * مثال لملف بيانات الاستضافة.
 * انسخيه باسم config.local.php (بجانب config.php) واكتبي بيانات قاعدة البيانات من لوحة الاستضافة.
 * هذا الملف مستثنى من GitHub (.gitignore) حتى لا تظهر كلمة السر للعامة.
 */
return [
    'servername' => 'sqlXXX.infinityfree.com', // Host من لوحة الاستضافة (MySQL Hostname)
    'username'   => 'if0_XXXXXXXX',            // اسم مستخدم MySQL
    'password'   => 'كلمة_سر_الحساب',          // كلمة السر
    'dbname'     => 'if0_XXXXXXXX_cafe_db',    // اسم قاعدة البيانات كما تظهر في الاستضافة
    'port'       => '3306',
];
