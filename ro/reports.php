<?php
include "layout.php";
include "config.php";

$result = $conn->query("
SELECT *
FROM beneficiaries
ORDER BY id DESC
");
?>

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="container-fluid">

<h2 class="mb-4 text-center">
📊 تقرير المستفيدين
</h2>

<table id="myTable" class="table table-bordered table-striped">

<thead>
<tr>

<th>الرقم</th>
<th>اسم الحالة</th>
<th>الرقم القومي</th>
<th>رقم الهاتف</th>
<th>الحالة الاجتماعية</th>
<th>اسم الزوج</th>
<th>الرقم القومي للزوج</th>
<th>عدد أفراد الأسرة</th>
<th>عدد الوجبات</th>
<th>تاريخ الإضافة</th>
<th>تعديل</th>
<th>حذف</th>

</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['name'] ?></td>

<td><?= $row['national_id'] ?></td>

<td><?= $row['phone'] ?></td>

<td><?= $row['marital_status'] ?></td>

<td><?= $row['husband_name'] ?></td>

<td><?= $row['husband_national_id'] ?></td>

<td><?= $row['family_members'] ?></td>

<td><?= $row['meals'] ?></td>

<td><?= $row['created_at'] ?></td>

<td>
<a href="edit_beneficiary.php?id=<?= $row['id'] ?>" target="_blank">
تعديل
</a></a>
</td>

<td>
<a href="delete_beneficiary.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('هل تريد حذف الحالة؟');">
حذف
</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){

    $('#myTable').DataTable({
        language:{
            url:'https://cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
        }
    });

});
</script>

</div>
</body>
</html>