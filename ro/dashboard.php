<?php
include "layout.php";
include "config.php";

$usersCount = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$beneficiariesCount = $conn->query("SELECT COUNT(*) as total FROM beneficiaries")->fetch_assoc()['total'];
?>

<div class="container-fluid">

<div style="display:flex;align-items:center;gap:15px;margin-bottom:20px;">

    <img src="logo.png"
         width="80"
         height="80"
         style="border-radius:50%;">

    <div>
        <h2>مؤسسة RO الخيرية</h2>
        <p>لوحة التحكم الرئيسية</p>
    </div>

</div>

<div class="row">

    <div class="col-md-4">
        <div class="card card-box p-4 text-center">
            <h4>👥 المستخدمين</h4>
            <h2><?= $usersCount ?></h2>
            <p>إجمالي المستخدمين</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-box p-4 text-center">
            <h4>❤️ المستفيدين</h4>
            <h2><?= $beneficiariesCount ?></h2>
            <p>إجمالي المستفيدين</p>
        </div>
    </div>
<div class="col-md-4">
    <div class="card card-box p-4 text-center">

        <h4>📊 التقارير</h4>

        <p>عرض تقارير المستفيدين</p>

        <a href="reports.php" class="btn btn-primary">
            فتح التقارير
        </a>

    </div>
</div>
        </div>
    </div>

</div>

</div>

</div>
</body>
</html>