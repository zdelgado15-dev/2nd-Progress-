<?php

include("../config/db.php");

$id = $_POST['id'];

$property_number = $_POST['property_number'];
$entity_name = $_POST['entity_name'];
$description = $_POST['description'];
$quantity = $_POST['quantity'];
$fair_value = $_POST['fair_value'];
$status = $_POST['status'];
$remarks = $_POST['remarks'];

$query = "
UPDATE assets

SET

property_number='$property_number',
entity_name='$entity_name',
description='$description',
quantity='$quantity',
fair_value='$fair_value',
status='$status',
remarks='$remarks'

WHERE id='$id'
";

mysqli_query($conn,$query);

header("Location:index.php");
exit();