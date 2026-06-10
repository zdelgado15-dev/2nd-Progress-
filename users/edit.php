<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM users WHERE id='$id'"
);

$user = mysqli_fetch_assoc($result);

?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">
<h4>Edit User</h4>
</div>

<div class="container-fluid">

<form action="update.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $user['id']; ?>">

<div class="mb-3">
<label>Full Name</label>

<input
type="text"
name="fullname"
class="form-control"
value="<?= $user['fullname']; ?>">
</div>

<div class="mb-3">
<label>Username</label>

<input
type="text"
name="username"
class="form-control"
value="<?= $user['username']; ?>">
</div>

<div class="mb-3">
<label>New Password</label>

<input
type="text"
name="password"
class="form-control"
placeholder="Leave blank to keep current password">
</div>

<div class="mb-3">
<label>Role</label>

<select
name="role"
class="form-control">

<option value="Admin"
<?= $user['role']=='Admin' ? 'selected' : ''; ?>>
Admin
</option>

<option value="Staff"
<?= $user['role']=='Staff' ? 'selected' : ''; ?>>
Staff
</option>

</select>

</div>

<div class="mb-3">
<label>Status</label>

<select
name="status"
class="form-control">

<option value="Active"
<?= $user['status']=='Active' ? 'selected' : ''; ?>>
Active
</option>

<option value="Inactive"
<?= $user['status']=='Inactive' ? 'selected' : ''; ?>>
Inactive
</option>

</select>

</div>

<button
type="submit"
class="btn btn-success">

Update User

</button>

<a href="index.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

<?php include("../includes/footer.php"); ?>