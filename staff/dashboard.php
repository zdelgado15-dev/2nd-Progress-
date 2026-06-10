<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Staff'){
    header("Location: ../login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Staff Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container-fluid">

<span class="navbar-brand">
ADSSU-BAP Staff
</span>

<span class="text-white">
<?php echo $_SESSION['fullname']; ?>
</span>

</div>
</nav>

<div class="container mt-4">

<h2>Welcome Staff</h2>

<div class="row">

<div class="col-md-4">
<div class="card">
<div class="card-body">
My Tasks
<h3>0</h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card">
<div class="card-body">
Inventory
<h3>0</h3>
</div>
</div>
</div>

</div>

</div>

</body>
</html>