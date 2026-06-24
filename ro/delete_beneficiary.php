<?php
include "config.php";
include "auth.php";

onlyAdmin();

$id = intval($_GET['id'] ?? 0);

if($id > 0){

    $stmt = $conn->prepare("DELETE FROM beneficiaries WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

}

header("Location: reports.php");
exit();
?>