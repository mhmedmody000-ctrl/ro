<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* لازم تسجيل دخول */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* صلاحيات */
function hasPermission($perm){

    if($_SESSION['role'] == 'admin') return true;

    if(isset($_SESSION['permissions']) && $_SESSION['permissions'] == 'all'){
        return true;
    }

    return isset($_SESSION['permissions']) && 
           str_contains($_SESSION['permissions'], $perm);
}

/* أدمن فقط */
function onlyAdmin(){
    if($_SESSION['role'] != 'admin'){
        die("❌ غير مسموح");
    }
}
?>