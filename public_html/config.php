<?php
$host = "localhost";
$user = "root";      // عدّل حسب الاستضافة
$pass = "";
$db   = "phone_pro1";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات");
}
?>