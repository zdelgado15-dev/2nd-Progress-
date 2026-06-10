<?php

session_start();

include("../config/db.php");
include("../config/log.php");

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];
$status = $_POST['status'];

if(!empty($password)){

$query = "
UPDATE users

SET

fullname='$fullname',
username='$username',
password='$password',
role='$role',
status='$status'

WHERE id='$id'
";

}else{

$query = "
UPDATE users

SET

fullname='$fullname',
username='$username',
role='$role',
status='$status'

WHERE id='$id'
";

}

mysqli_query($conn,$query);
addLog(
$conn,
$_SESSION['user_id'],
$_SESSION['fullname'],
"Updated User: ".$username
);

header("Location:index.php");
exit();