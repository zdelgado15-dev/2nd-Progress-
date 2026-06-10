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
'Transaction Report',
0,
1,
'C'
);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(30,10,'Property No',1);
$pdf->Cell(40,10,'Type',1);
$pdf->Cell(30,10,'Quantity',1);
$pdf->Cell(50,10,'Remarks',1);
$pdf->Cell(40,10,'Date',1);

$pdf->Ln();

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

$pdf->SetFont('Arial','',9);

while($row = mysqli_fetch_assoc($query)){

    $pdf->Cell(
    30,
    10,
    $row['property_number'],
    1
    );

    $pdf->Cell(
    40,
    10,
    $row['transaction_type'],
    1
    );

    $pdf->Cell(
    30,
    10,
    $row['quantity'],
    1
    );

    $pdf->Cell(
    50,
    10,
    substr($row['remarks'],0,20),
    1
    );

    $pdf->Cell(
    40,
    10,
    $row['created_at'],
    1
    );

    $pdf->Ln();

}

$pdf->Output();