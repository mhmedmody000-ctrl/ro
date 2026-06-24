<?php
include "config.php";
include "auth.php";
include "layout.php";

onlyAdmin();

$search = $_GET['search'] ?? "";

$like = "%$search%";

$stmt = $conn->prepare("
SELECT * FROM beneficiaries
WHERE name LIKE ? OR national_id LIKE ? OR phone LIKE ?
ORDER BY id DESC
");

$stmt->bind_param("sss",$like,$like,$like);
$stmt->execute();

$result = $stmt->get_result();
?>

<h3>📋 المستفيدين</h3>

<form>
<input name="search" placeholder="بحث..." value="<?= $search ?>" class="form-control mb-2">
</form>

<table>
<tr>
<th>ID</th>
<th>الاسم</th>
<th>الرقم</th>
<th>الهاتف</th>
<th>الحالة</th>
<th>تحكم</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['national_id'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['marital_status'] ?></td>
<td>
<a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">تعديل</a>
<a class="btn delete" href="delete.php?id=<?= $row['id'] ?>">حذف</a>
</td>
</tr>
<?php endwhile; ?>

</table>

</div></body></html>