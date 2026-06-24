<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>RO ERP System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Tahoma;
}

.sidebar{
    position:fixed;
    right:0;
    top:0;
    width:260px;
    height:100vh;
    background:#111827;
    color:white;
    overflow:auto;
}
.brand{
    text-align:center;
    padding:20px;
    font-size:18px;
    font-weight:bold;
    border-bottom:1px solid #374151;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#1f2937;
}

.content{
    margin-right:260px;
    padding:20px;
}

.card-box{
    border:none;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

</style>

</head>
<body>

<div class="sidebar">

<div class="brand">
<div class="brand">

    <img src="logo.png"
         width="80"
         style="border-radius:50%;margin-bottom:10px;">

    <br>

    <span>مؤسسة RO الخيرية</span>

</div></div>

<a href="dashboard.php">
<i class="fa fa-home"></i>
الرئيسية
</a>

<a href="users.php">
<i class="fa fa-users"></i>
المستخدمين
</a>

<a href="beneficiaries.php">
<i class="fa fa-hand-holding-heart"></i>
المستفيدين
</a>

<a href="permissions.php">
<i class="fa fa-key"></i>
الصلاحيات
</a>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i>
خروج
</a>

</div>

<div class="content">
