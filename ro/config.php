<?php

$conn = new mysqli("localhost", "root", "", "ro_system");

if ($conn->connect_error) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>