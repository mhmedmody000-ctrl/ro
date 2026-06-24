<?php
session_start();
include "config.php";
include "auth.php";

onlyAdmin();

if(!isset($_GET['id'])){
    die("❌ لم يتم تحديد المستخدم");
}

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM users WHERE id=$id");

if(!$result || $result->num_rows == 0){
    die("❌ المستخدم غير موجود");
}

$user = $result->fetch_assoc();

$currentPermissions = [];

if(!empty($user['permissions'])){
    $currentPermissions = explode(",", $user['permissions']);
}

/* حفظ الصلاحيات */
if(isset($_POST['save'])){

    $perms = isset($_POST['permissions'])
        ? implode(",", $_POST['permissions'])
        : "";

    $stmt = $conn->prepare("UPDATE users SET permissions=? WHERE id=?");
    $stmt->bind_param("si", $perms, $id);
    $stmt->execute();

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الصلاحيات</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<div class="card">
<div class="card-body">

<h3>🔐 تعديل الصلاحيات - <?= htmlspecialchars($user['username']) ?></h3>

<form method="POST">

<div class="form-check">
<input class="form-check-input" type="checkbox"
name="permissions[]"
value="beneficiaries_add"
<?= in_array('beneficiaries_add',$currentPermissions)?'checked':''; ?>>
<label class="form-check-label">
إضافة مستفيدين
</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox"
name="permissions[]"
value="beneficiaries_view"
<?= in_array('beneficiaries_view',$currentPermissions)?'checked':''; ?>>
<label class="form-check-label">
عرض المستفيدين
</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox"
name="permissions[]"
value="beneficiaries_report"
<?= in_array('beneficiaries_report',$currentPermissions)?'checked':''; ?>>
<label class="form-check-label">
التقارير
</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox"
name="permissions[]"
value="users_manage"
<?= in_array('users_manage',$currentPermissions)?'checked':''; ?>>
<label class="form-check-label">
إدارة المستخدمين
</label>
</div>

<br>

<button type="submit" name="save" class="btn btn-success">
💾 حفظ الصلاحيات
</button>

<a href="users.php" class="btn btn-secondary">
رجوع
</a><a href="permissions.php?id=<?=$row['id']?>" class="btn btn-info btn-sm">
    الصلاحيات
</a>

</form>

</div>
</div>

</div>

</body>
</html>
