<?php

session_start();

if($_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$result = mysqli_query(
$conn,
"
SELECT *
FROM activity_logs

ORDER BY id DESC
"
);

?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">
<h4>Activity Logs</h4>
</div>

<div class="container-fluid">

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>User</th>
<th>Action</th>
<th>Date</th>

</tr>

<?php while($log = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $log['id']; ?></td>

<td><?= $log['fullname']; ?></td>

<td><?= $log['action']; ?></td>

<td><?= $log['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include("../includes/footer.php"); ?>