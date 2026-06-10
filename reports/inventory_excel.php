<?php

session_start();
include("../config/db.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Inventory_Report.xls");

echo "
<table border='1'>

<tr>
<th>ID</th>
<th>Property Number</th>
<th>Entity Name</th>
<th>Species</th>
<th>Category</th>
<th>Quantity</th>
<th>Fair Value</th>
<th>Status</th>
</tr>
";

$query = mysqli_query(
$conn,
"
SELECT assets.*,
species.species_name,
categories.category_name

FROM assets

LEFT JOIN species
ON assets.species_id = species.id

LEFT JOIN categories
ON assets.category_id = categories.id

ORDER BY assets.id DESC
"
);

while($row = mysqli_fetch_assoc($query)){

    echo "<tr>";

    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['property_number']."</td>";
    echo "<td>".$row['entity_name']."</td>";
    echo "<td>".$row['species_name']."</td>";
    echo "<td>".$row['category_name']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td>".$row['fair_value']."</td>";
    echo "<td>".$row['status']."</td>";

    echo "</tr>";
}

echo "</table>";