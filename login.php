<?php
session_start();

if(isset($_SESSION['role'])){

    if($_SESSION['role'] == "Admin"){
        header("Location: admin/dashboard.php");
        exit();
    }

    if($_SESSION['role'] == "Staff"){
        header("Location: staff/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>ADSSU-BAP Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-header text-center">
<h3>ADSSU-BAP</h3>
</div>

<div class="card-body">

<form action="authenticate.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-success w-100">
Login
</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
