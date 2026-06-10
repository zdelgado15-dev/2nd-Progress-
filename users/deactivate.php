<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");
include("../config/log.php");

$id = $_GET['id'];

/*
Prevent admin from deactivating themselves
*/
if($id == $_SESSION['user_id']){
    die("You cannot deactivate your own account.");
}

mysqli_query(
$conn,
"
UPDATE users

SET status='Inactive'

WHERE id='$id'
"
);

addLog(
$conn,
$_SESSION['user_id'],
$_SESSION['fullname'],
"Deactivated User ID ".$id
);
header("Location:index.php");
exit();