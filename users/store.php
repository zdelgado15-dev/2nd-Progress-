e<?php

session_start();

include("../config/db.php");
include("../config/log.php");

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$check = mysqli_query(
$conn,
"SELECT * FROM users
WHERE username='$username'"
);

if(mysqli_num_rows($check) > 0){

die("Username already exists.");

}

mysqli_query(
$conn,
"
INSERT INTO users
(
fullname,
username,
password,
role,
status
)

VALUES
(
'$fullname',
'$username',
'$password',
'$role',
'Active'
)
"
);
addLog(
$conn,
$_SESSION['user_id'],
$_SESSION['fullname'],
"Created User: ".$username
);

header("Location:index.php");
exit();