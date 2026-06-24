<?php
session_start();
include "config.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$region   = trim($_POST['region']);

$stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND region=?");
$stmt->bind_param("ss", $username, $region);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {

    if ($password == $user['password']) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = $user['username'];
        $_SESSION['role']    = $user['role'];

        header("Location: dashboard.php");
        exit();

    } else {
        echo "❌ كلمة المرور غير صحيحة";
    }

} else {
    echo "❌ المستخدم غير موجود";
}
?>