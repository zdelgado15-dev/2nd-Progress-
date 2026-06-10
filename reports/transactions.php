<?php

include("../config/db.php");
$start = $_GET['start'] ?? '';
$end = $_GET['end'] ?? '';
if($start && $end){

$query = "
SELECT
transactions.*,
assets.property_number

FROM transactions

LEFT JOIN assets
ON transactions.asset_id = assets.id

WHERE DATE(transactions.created_at)
BETWEEN '$start' AND '$end'

ORDER BY transactions.id DESC
";

}else{

$query = "
SELECT
transactions.*,
assets.property_number

FROM transactions

LEFT JOIN assets
ON transactions.asset_id = assets.id

ORDER BY transactions.id DESC
";

}

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Transaction Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Transaction Report</h2>

<button
onclick="window.print()"
class="btn btn-primary mb-3">

Print Report

</button>


<form method="GET" class="row mb-3">

<div class="col-md-4">
<input
type="date"
name="start"
class="form-control">
</div>

<div class="col-md-4">
<input
type="date"
name="end"
class="form-control">
</div>

<div class="col-md-4">

<button
type="submit"
class="btn btn-success">

Filter

</button>

</div>

</form>

<table class="table table-bordered">

<tr>

<th>Property No.</th>
<th>Type</th>
<th>Quantity</th>
<th>Date</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['property_number']; ?></td>
<td><?= $row['transaction_type']; ?></td>
<td><?= $row['quantity']; ?></td>
<td><?= $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>