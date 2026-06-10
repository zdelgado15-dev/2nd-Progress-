<?php

include("../config/db.php");

$query = "
SELECT
assets.*,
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

<!DOCTYPE html>
<html>

<head>

<title>Inventory Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Inventory Report</h2>

<button
onclick="window.print()"
class="btn btn-success mb-3">

Print Report

</button>

<table class="table table-bordered">

<tr>

<th>Property No.</th>
<th>Species</th>
<th>Category</th>
<th>Quantity</th>
<th>Status</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['property_number']; ?></td>
<td><?= $row['species_name']; ?></td>
<td><?= $row['category_name']; ?></td>
<td><?= $row['quantity']; ?></td>
<td><?= $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>