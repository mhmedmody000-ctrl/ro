<?php
session_start();
include "config.php";

if(!isset($_GET['id'])){
    die("❌ لم يتم تحديد المستخدم");
}

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM users WHERE id=$id");

if(!$result || $result->num_rows == 0){
    die("❌ المستخدم غير موجود");
}

$user = $result->fetch_assoc();

if(isset($_POST['save'])){

    $username = trim($_POST['username']);
    $region   = trim($_POST['region']);
    $role     = trim($_POST['role']);
    $password = trim($_POST['password']);

    if(!empty($password)){

        $stmt = $conn->prepare(
            "UPDATE users
             SET username=?, region=?, role=?, password=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "ssssi",
            $username,
            $region,
            $role,
            $password,
            $id
        );

    }else{

        $stmt = $conn->prepare(
            "UPDATE users
             SET username=?, region=?, role=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "sssi",
            $username,
            $region,
            $role,
            $id
        );
    }

    $stmt->execute();

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>

<meta charset="UTF-8">
<title>تعديل مستخدم</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<div class="card">
<div class="card-body">

<h3>✏️ تعديل مستخدم</h3>

<form method="POST">

<div class="mb-3">
<label>اسم المستخدم</label>
<input
type="text"
name="username"
class="form-control"
value="<?= htmlspecialchars($user['username']) ?>"
required>
</div>

<div class="mb-3">
<label>المنطقة</label>
<input
type="text"
name="region"
class="form-control"
value="<?= htmlspecialchars($user['region']) ?>"
required>
</div>

<div class="mb-3">
<label>الصلاحية</label>

<select name="role" class="form-control">

<option value="user"
<?= ($user['role']=="user") ? "selected" : "" ?>>
User
</option>

<option value="admin"
<?= ($user['role']=="admin") ? "selected" : "" ?>>
Admin
</option>

</select>

</div>

<div class="mb-3">
<label>كلمة المرور الجديدة</label>

<input
type="text"
name="password"
class="form-control"
placeholder="اتركها فارغة إذا لا تريد تغييرها">

</div>

<button
type="submit"
name="save"
class="btn btn-success">

💾 حفظ التعديلات

</button>

<a href="users.php" class="btn btn-secondary">
رجوع
</a>

</form>

</div>
</div>

</div>

</body>
</html>
