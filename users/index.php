<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$result = mysqli_query(
$conn,
"SELECT * FROM users ORDER BY id DESC"
);

?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">
<h4>User Management</h4>
</div>

<div class="container-fluid">

<a href="create.php" class="btn btn-success mb-3">
Add Staff
</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Username</th>
<th>Role</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($user = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $user['id']; ?></td>
<td><?= $user['fullname']; ?></td>
<td><?= $user['username']; ?></td>
<td><?= $user['role']; ?></td>
<td><?= $user['status']; ?></td>

<td>

<a href="edit.php?id=<?= $user['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<?php if($user['status'] == 'Active'){ ?>

<a href="deactivate.php?id=<?= $user['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Deactivate this user?')">
Deactivate
</a>

<?php } else { ?>

<a href="activate.php?id=<?= $user['id']; ?>"
class="btn btn-success btn-sm">
Activate
</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include("../includes/footer.php"); ?>