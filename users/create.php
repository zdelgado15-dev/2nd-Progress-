<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">
<h4>Add User</h4>
</div>

<div class="container-fluid">

<form action="store.php" method="POST">

<div class="mb-3">
<label>Full Name</label>
<input
type="text"
name="fullname"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Username</label>
<input
type="text"
name="username"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input
type="password"
name="password"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Role</label>

<select
name="role"
class="form-control">

<option value="Staff">Staff</option>
<option value="Admin">Admin</option>

</select>

</div>

<button
type="submit"
class="btn btn-success">

Create User

</button>

<a href="index.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

<?php include("../includes/footer.php"); ?>