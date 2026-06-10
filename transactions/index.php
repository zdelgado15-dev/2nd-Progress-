<?php

session_start();

include("../config/db.php");

$query = "
SELECT
transactions.*,
assets.property_number

FROM transactions

LEFT JOIN assets
ON transactions.asset_id = assets.id

ORDER BY transactions.id DESC
";

$result = mysqli_query($conn,$query);

?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">

<a href="../admin/dashboard.php"
class="btn btn-secondary btn-sm">
← 
</a>

</div>

<div class="container-fluid mt-4">

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h2>Transactions</h2>

<a href="create.php"
class="btn btn-success">
New Transaction
</a>

</div>

<hr>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Property Number</th>
<th>Type</th>
<th>Quantity</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['property_number']; ?></td>

<td><?= $row['transaction_type']; ?></td>

<td><?= $row['quantity']; ?></td>

<td><?= $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include("../includes/footer.php"); ?>