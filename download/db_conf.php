<?php
$servername = "sql104.infinityfree.com";
$username   = "if0_42730927";
$password   = "Hiplantp2002"; // انسخي كلمة المرور عن طريق الضغط على أيقونة النسخ بجانب النجوم في الشاشة
$dbname     = "if0_42730927_Plant";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
