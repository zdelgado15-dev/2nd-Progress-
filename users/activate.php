<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");
include("../config/log.php");
addLog(
$conn,
$_SESSION['user_id'],
$_SESSION['fullname'],
"Activated User ID ".$id
);

$id = $_GET['id'];

mysqli_query(
$conn,
"
UPDATE users
SET status='Active'
WHERE id='$id'
"
);

header("Location:index.php");
exit();