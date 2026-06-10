<?php

include("../config/db.php");

$species_id = $_POST['species_id'];

$query = "
SELECT *
FROM categories
WHERE species_id='$species_id'
";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result))
{
?>

<option value="<?= $row['id']; ?>">
<?= $row['category_name']; ?>
</option>

<?php
}
?>