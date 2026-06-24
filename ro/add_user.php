<?php
include "config.php";

if(isset($_POST['save'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $region   = $_POST['region'];
    $role     = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users(username,password,region,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$username,$password,$region,$role);

    if($stmt->execute()){
        header("Location: users.php");
        exit();
    }else{
        echo "خطأ في الحفظ";
    }
}$national_id = $_POST['national_id'];

$check = $conn->prepare(
    "SELECT id FROM beneficiaries WHERE national_id=?"
);

$check->bind_param("s", $national_id);
$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){

    echo "<div class='alert alert-danger'>
    ❌ الرقم القومي مسجل بالفعل في النظام
    </div>";

    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة مستخدم</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>إضافة مستخدم جديد</h3>

<form method="POST">

    <div class="mb-3">
        <label>اسم المستخدم</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>كلمة المرور</label>
        <input type="text" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>المنطقة</label>
        <input type="text" name="region" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>الصلاحية</label>
        <select name="role" class="form-control">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button type="submit" name="save" class="btn btn-success">
        حفظ المستخدم
    </button>

</form>

</body>
</html>