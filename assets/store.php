<?php

include("../config/db.php");
include("../phpqrcode/qrlib.php");

$property_number = $_POST['property_number'];
$entity_name = $_POST['entity_name'];
$species_id = $_POST['species_id'];
$category_id = $_POST['category_id'];
$description = $_POST['description'];
$quantity = $_POST['quantity'];
$fair_value = $_POST['fair_value'];
$remarks = $_POST['remarks'];

$qr_code = uniqid("ASSET-");

$query = "
INSERT INTO assets
(
property_number,
entity_name,
species_id,
category_id,
description,
quantity,
fair_value,
remarks,
qr_code
)

VALUES
(
'$property_number',
'$entity_name',
'$species_id',
'$category_id',
'$description',
'$quantity',
'$fair_value',
'$remarks',
'$qr_code'
)
";

mysqli_query($conn,$query);

$asset_id = mysqli_insert_id($conn);

/*
 QR Content
*/
$qr_content =
"http://localhost/ADSSU_BAP_SYSTEM/assets/show.php?id=".$asset_id;

/*
 QR Image Location
*/
$qr_file =
"../uploads/qrcodes/".$qr_code.".png";

/*
 Generate QR
*/
QRcode::png(
$qr_content,
$qr_file,
QR_ECLEVEL_L,
5
);

/*
 Save QR Path
*/
mysqli_query(
$conn,
"
UPDATE assets

SET qr_image='$qr_file'

WHERE id='$asset_id'
"
);

header("Location:index.php");
exit();