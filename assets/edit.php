<?php

include("../config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM assets WHERE id='$id'";
$result = mysqli_query($conn,$query);

$asset = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>
<title>Edit Asset</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Edit Asset</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $asset['id']; ?>">

<div class="mb-3">
<label>Property Number</label>
<input type="text"
name="property_number"
class="form-control"
value="<?= $asset['property_number']; ?>">
</div>

<div class="mb-3">
<label>Entity Name</label>
<input type="text"
name="entity_name"
class="form-control"
value="<?= $asset['entity_name']; ?>">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"><?= $asset['description']; ?></textarea>
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number"
name="quantity"
class="form-control"
value="<?= $asset['quantity']; ?>">
</div>

<div class="mb-3">
<label>Fair Value</label>
<input type="number"
step="0.01"
name="fair_value"
class="form-control"
value="<?= $asset['fair_value']; ?>">
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="Active">Active</option>
<option value="Sold">Sold</option>
<option value="Dead">Dead</option>
<option value="Transferred">Transferred</option>

</select>

</div>

<div class="mb-3">
<label>Remarks</label>
<textarea name="remarks" class="form-control"><?= $asset['remarks']; ?></textarea>
</div>

<button type="submit" class="btn btn-success">
Update Asset
</button>

<a href="index.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>