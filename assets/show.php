<?php

include("../config/db.php");

$id = $_GET['id'];

$query = "
SELECT assets.*,
species.species_name,
categories.category_name

FROM assets

LEFT JOIN species
ON assets.species_id = species.id

LEFT JOIN categories
ON assets.category_id = categories.id

WHERE assets.id='$id'
";

$result = mysqli_query($conn,$query);

$asset = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Asset Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h3>Asset Details</h3>
</div>

<div class="card-body">

<p>
<strong>Property Number:</strong>
<?= $asset['property_number']; ?>
</p>

<p>
<strong>Entity Name:</strong>
<?= $asset['entity_name']; ?>
</p>

<p>
<strong>Species:</strong>
<?= $asset['species_name']; ?>
</p>

<p>
<strong>Category:</strong>
<?= $asset['category_name']; ?>
</p>

<p>
<strong>Description:</strong>
<?= $asset['description']; ?>
</p>

<p>
<strong>Quantity:</strong>
<?= $asset['quantity']; ?>
</p>

<p>
<strong>Fair Value:</strong>
₱<?= number_format($asset['fair_value'],2); ?>
</p>

<p>
<strong>Status:</strong>
<?= $asset['status']; ?>
</p>

<p>
<strong>Remarks:</strong>
<?= $asset['remarks']; ?>
</p>

<p>
<strong>Date Created:</strong>
<?= $asset['created_at']; ?>
</p>

<hr>

<h4>QR Code Tag</h4>

<?php if(!empty($asset['qr_image'])){ ?>

<img
src="<?= $asset['qr_image']; ?>"
width="250"
class="img-thumbnail">

<br><br>

<a
href="<?= $asset['qr_image']; ?>"
target="_blank"
class="btn btn-success">

Open QR Image

</a>

<?php } ?>

<a href="index.php"
class="btn btn-secondary">
Back
</a>

</div>

</div>

</div>

</body>

</html>