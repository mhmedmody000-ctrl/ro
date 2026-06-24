<?php
include "config.php";

if(!isset($_GET['id'])){
    die("❌ لم يتم تحديد المستخدم");
}

$id = (int)$_GET['id'];

$conn->query("DELETE FROM users WHERE id=$id");

header("Location: users.php");
exit();
?>
