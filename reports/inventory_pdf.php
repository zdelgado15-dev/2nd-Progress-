<?php

session_start();

include("../config/db.php");
require("../fpdf19/fpdf.php");

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',16);

$pdf->Cell(
190,
10,
'Biological Assets Inventory Report',
0,
1,
'C'
);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(15,10,'ID',1);
$pdf->Cell(40,10,'Property No',1);
$pdf->Cell(40,10,'Species',1);
$pdf->Cell(40,10,'Category',1);
$pdf->Cell(25,10,'Quantity',1);
$pdf->Cell(30,10,'Status',1);

$pdf->Ln();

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

$pdf->SetFont('Arial','',10);

while($row = mysqli_fetch_assoc($query)){

    $pdf->Cell(15,10,$row['id'],1);

    $pdf->Cell(
    40,
    10,
    $row['property_number'],
    1
    );

    $pdf->Cell(
    40,
    10,
    $row['species_name'],
    1
    );

    $pdf->Cell(
    40,
    10,
    $row['category_name'],
    1
    );

    $pdf->Cell(
    25,
    10,
    $row['quantity'],
    1
    );

    $pdf->Cell(
    30,
    10,
    $row['status'],
    1
    );

    $pdf->Ln();

}

$pdf->Output();