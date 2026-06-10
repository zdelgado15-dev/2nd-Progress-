<?php

include("../config/db.php");

$species = mysqli_query($conn,"SELECT * FROM species");
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Asset</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Add Biological Asset</h2>

<form action="store.php" method="POST">

<div class="mb-3">
<label>Property Number</label>
<input type="text" name="property_number" class="form-control">
</div>

<div class="mb-3">
<label>Entity Name</label>
<input type="text" name="entity_name" class="form-control">
</div>

<div class="mb-3">

<label>Species</label>

<select
name="species_id"
id="species"
class="form-control">

<option value="">Select Species</option>

<?php while($sp = mysqli_fetch_assoc($species)){ ?>

<option value="<?= $sp['id']; ?>">
<?= $sp['species_name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Category</label>

<select
name="category_id"
id="category"
class="form-control">

<option value="">
Select Category
</option>

</select>

</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number" name="quantity" class="form-control">
</div>

<div class="mb-3">
<label>Fair Value</label>
<input type="number"
step="0.01"
name="fair_value"
class="form-control">
</div>

<div class="mb-3">
<label>Remarks</label>
<textarea name="remarks" class="form-control"></textarea>
</div>

<button type="submit"
class="btn btn-success">
Save Asset
</button>

</form>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$('#species').change(function(){

var species_id = $(this).val();

$.ajax({

url:'get_categories.php',
type:'POST',

data:{
species_id:species_id
},

success:function(data){

$('#category').html(data);

}

});

});

</script>

</body>

</html>