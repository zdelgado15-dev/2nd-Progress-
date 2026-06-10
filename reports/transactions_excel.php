<?php

session_start();
include("../config/db.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Transaction_Report.xls");

echo "
<table border='1'>

<tr>
<th>Property Number</th>
<th>Transaction Type</th>
<th>Quantity</th>
<th>Remarks</th>
<th>Date</th>
</tr>
";

$query = mysqli_query(
$conn,
"
SELECT
transactions.*,
assets.property_number

FROM transactions

LEFT JOIN assets
ON transactions.asset_id = assets.id

ORDER BY transactions.id DESC
"
);

while($row = mysqli_fetch_assoc($query)){

    echo "<tr>";

    echo "<td>".$row['property_number']."</td>";
    echo "<td>".$row['transaction_type']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td>".$row['remarks']."</td>";
    echo "<td>".$row['created_at']."</td>";

    echo "</tr>";
}

echo "</table>";