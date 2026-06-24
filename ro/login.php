<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>تسجيل الدخول - RO System</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Tahoma, Arial;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
}

.login-box{

    width:400px;
    background:#fff;

    border-radius:20px;

    padding:35px;

    box-shadow:0 15px 40px rgba(0,0,0,.25);

    text-align:center;
}

.logo{

    width:90px;
    height:90px;

    margin:auto;
    margin-bottom:15px;

    border-radius:50%;

    background:#111827;

    color:#fff;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:35px;
}

.title{
    font-size:28px;
    font-weight:bold;
    color:#111827;
}

.sub{
    color:#6b7280;
    margin-top:5px;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:15px;
    text-align:right;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    color:#374151;
}

.form-control{

    width:100%;

    padding:12px;

    border:1px solid #d1d5db;

    border-radius:10px;

    outline:none;
}

.form-control:focus{
    border-color:#2563eb;
}

.login-btn{

    width:100%;

    border:none;

    background:#111827;

    color:white;

    padding:12px;

    border-radius:10px;

    cursor:pointer;

    font-size:16px;

    transition:.3s;
}

.login-btn:hover{
    background:#1f2937;
}

.footer{
    margin-top:15px;
    color:#9ca3af;
    font-size:13px;
}

</style>

</head>
<body>

<div class="login-box">


<div class="title">
<img src="logo.png" width="100">

</h2>

</div>

<div class="sub">
تسجيل الدخول للنظام
</div>

<form action="check_login.php" method="POST">

<div class="form-group">
<label>اسم المستخدم</label>
<input
type="text"
name="username"
class="form-control"
required>
</div>

<div class="form-group">
<label>المنطقة</label>
<input
type="text"
name="region"
class="form-control"
required>
</div>

<div class="form-group">
<label>كلمة المرور</label>
<input
type="password"
name="password"
class="form-control"
required>
</div>

<button type="submit" class="login-btn">
<i class="fa-solid fa-right-to-bracket"></i>
دخول
</button>

</form>

<div class="footer">
RO ERP System © 2026
</div>

</div>

</body>
</html>
