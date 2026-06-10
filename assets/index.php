<?php
session_start();

include("../config/db.php");

if(!$conn){
    die("Database connection not found.");
}

$query = "
SELECT assets.*, 
species.species_name,
categories.category_name

FROM assets

LEFT JOIN species
ON assets.species_id = species.id

LEFT JOIN categories
ON assets.category_id = categories.id

ORDER BY assets.id DESC
";

$result = mysqli_query($conn,$query);
?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">

<h4>Biological Assets</h4>

<a href="../admin/dashboard.php"
class="btn btn-secondary btn-sm">
←
</a>

</div>

<div class="container-fluid mt-4">

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h2>Biological Assets</h2>

<a href="create.php" class="btn btn-success">
Add Asset
</a>

</div>

<hr>

<table class="table table-bordered">

<thead>

<tr>
<th>ID</th>
<th>Property No.</th>
<th>Species</th>
<th>Category</th>
<th>Quantity</th>
<th>Status</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

echo "Rows Found: " . mysqli_num_rows($result);

?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['property_number']; ?></td>

<td><?= $row['species_name']; ?></td>

<td><?= $row['category_name']; ?></td>

<td><?= $row['quantity']; ?></td>

<td><?= $row['status']; ?></td>

<td>

<a href="show.php?id=<?= $row['id']; ?>"
class="btn btn-primary btn-sm">
View
</a>

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this asset?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include("../includes/footer.php"); ?>