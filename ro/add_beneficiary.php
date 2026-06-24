<?php
include "config.php";
include "auth.php";
include "layout.php";

onlyAdmin();

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $national_id = $_POST['national_id'];
    $phone = $_POST['phone'];
    $marital_status = $_POST['marital_status'];

    $husband_name = $_POST['husband_name'] ?? "";
    $husband_national_id = $_POST['husband_national_id'] ?? "";

    $family_members = intval($_POST['family_members']);
    $meals = ($family_members >= 5) ? 3 : 2;

    $stmt = $conn->prepare("
        INSERT INTO beneficiaries
        (name,national_id,phone,marital_status,husband_name,husband_national_id,family_members,meals)
        VALUES (?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "ssssssii",
        $name,$national_id,$phone,$marital_status,
        $husband_name,$husband_national_id,
        $family_members,$meals
    );

    $stmt->execute();

    header("Location: beneficiaries.php");
}
?>

<h3>➕ إضافة مستفيد</h3>

<form method="POST">
<input name="name" placeholder="الاسم" class="form-control mb-2">
<input name="national_id" placeholder="الرقم القومي" class="form-control mb-2">
<input name="phone" placeholder="الهاتف" class="form-control mb-2">

<select name="marital_status" class="form-control mb-2">
<option value="single">أعزب</option>
<option value="married">متزوج</option>
<option value="widow">أرمل</option>
<option value="divorced">مطلق</option>
</select>

<input name="husband_name" placeholder="اسم الزوج" class="form-control mb-2">
<input name="husband_national_id" placeholder="رقم الزوج" class="form-control mb-2">

<input type="number" name="family_members" placeholder="عدد الأسرة" class="form-control mb-2">

<button name="save" class="btn edit">حفظ</button>
</form>

</div></body></html>