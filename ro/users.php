<?php
include "layout.php";
include "config.php";
?>

<h2>المستخدمين</h2><a href="add_user.php" class="btn btn-primary mb-3">
    <i class="fa fa-plus"></i>
    إضافة مستخدم
</a>
</a>

<table class="table table-bordered table-striped">

<thead>
<tr>
<th>#</th>
<th>اسم المستخدم</th>
<th>المنطقة</th>
<th>الصلاحية</th>
<th>إجراءات</th>
</tr>
</thead>

<tbody>

<?php
$result = $conn->query("SELECT * FROM users");

while($row = $result->fetch_assoc()){
?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['region'] ?></td>
<td><?= $row['role'] ?></td>

<td><td>

<a href="edit_user.php?id=<?=$row['id']?>"
class="btn btn-warning btn-sm">
تعديل
</a>

<a href="delete_user.php?id=<?=$row['id']?>"
class="btn btn-danger btn-sm"
onclick="return confirm('هل تريد حذف المستخدم؟');">
حذف
</a>

<a href="permissions.php?id=<?=$row['id']?>"
class="btn btn-info btn-sm">
الصلاحيات
</a>

</td>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</body>
</html>
