<?php

include("../config/db.php");

$assets = mysqli_query(
$conn,
"SELECT * FROM assets"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Transaction</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>New Transaction</h2>

<form action="store.php" method="POST">

<div class="mb-3">

<label>Asset</label>

<select
name="asset_id"
class="form-control">

<?php while($asset=mysqli_fetch_assoc($assets)){ ?>

<option value="<?= $asset['id']; ?>">

<?= $asset['property_number']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Transaction Type</label>

<select
name="transaction_type"
class="form-control">

<option>Purchase</option>
<option>Birth</option>
<option>Sale</option>
<option>Death</option>
<option>Transfer</option>

</select>

</div>

<div class="mb-3">

<label>Quantity</label>

<input
type="number"
name="quantity"
class="form-control">

</div>

<div class="mb-3">

<label>Remarks</label>

<textarea
name="remarks"
class="form-control"></textarea>

</div>

<button
type="submit"
class="btn btn-success">

Save Transaction

</button>

</form>

</div>

</body>

</html>