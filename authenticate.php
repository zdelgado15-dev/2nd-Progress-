<?php

session_start();
include("config/db.php");
include("config/log.php");

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users
          WHERE username='$username'
          AND password='$password'
          AND status='Active'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];
        addLog(
$conn,
$user['id'],
$user['fullname'],
"Logged In"
);

        if($user['role'] == "Admin"){

            header("Location: admin/dashboard.php");
            exit();

        }else{

            header("Location: staff/dashboard.php");
            exit();

        }

    }else{

        echo "
<script>
alert('Invalid Username, Password, or Account Inactive');
window.location='login.php';
</script>
";

    }

}
?>