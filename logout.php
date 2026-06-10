<?php

session_start();

include("config/db.php");
include("config/log.php");

if(isset($_SESSION['user_id'])){

    addLog(
    $conn,
    $_SESSION['user_id'],
    $_SESSION['fullname'],
    "Logged Out"
    );

}

session_destroy();

header("Location: login.php");
exit();