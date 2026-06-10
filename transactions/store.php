<?php

session_start();

include("../config/db.php");

$asset_id = $_POST['asset_id'];
$type = $_POST['transaction_type'];
$quantity = $_POST['quantity'];
$remarks = $_POST['remarks'];

$user_id = $_SESSION['user_id'];

mysqli_query(
$conn,
"
INSERT INTO transactions
(
asset_id,
transaction_type,
quantity,
remarks,
created_by
)

VALUES
(
'$asset_id',
'$type',
'$quantity',
'$remarks',
'$user_id'
)
"
);

$asset = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM assets
WHERE id='$asset_id'"
)
);

$current_qty = $asset['quantity'];

if(
$type == "Purchase" ||
$type == "Birth"
){

$new_qty = $current_qty + $quantity;

}else{

$new_qty = $current_qty - $quantity;

}

mysqli_query(
$conn,
"
UPDATE assets

SET quantity='$new_qty'

WHERE id='$asset_id'
"
);

header("Location:index.php");
exit();