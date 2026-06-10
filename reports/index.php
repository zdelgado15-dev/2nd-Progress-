<?php
session_start();
?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="navbar-custom">


<a href="../admin/dashboard.php"
class="btn btn-secondary btn-sm">
←
</a>

</div>

<div class="container-fluid mt-4">

<div class="container mt-4">

<h2>Reports Module</h2>

<hr>

<div class="row">

<div class="col-md-6">

<div class="card">

<div class="card-body">

<h4>Inventory Report</h4>

<p>View all biological assets.</p>

<a href="inventory.php"
class="btn btn-success">
Open Report
</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card">

<div class="card-body">

<h4>Transaction Report</h4>

<p>View purchases, sales, births and mortality.</p>

<a href="transactions.php"
class="btn btn-primary">
Open Report
</a>

</div>

</div>

</div>

</div>

</div>
<div class="container-fluid">

<h3>Reports</h3>

<hr>

<a href="inventory_pdf.php"
class="btn btn-danger">

Export Inventory PDF

</a>

<a href="transactions_pdf.php"
class="btn btn-primary">

Export Transactions PDF

</a>

<a href="inventory_excel.php"
class="btn btn-success">
Export Inventory Excel
</a>

<a href="transactions_excel.php"
class="btn btn-success">
Export Transactions Excel
</a>

</div>

</div>

<?php include("../includes/footer.php"); ?>