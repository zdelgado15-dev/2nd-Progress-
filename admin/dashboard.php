<?php

session_start();
include("../config/db.php");

$total_livestock = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(quantity) as total FROM assets"
)
);

$poultry = mysqli_fetch_assoc(
mysqli_query(
$conn,
"
SELECT SUM(quantity) as total
FROM assets
LEFT JOIN species
ON assets.species_id = species.id
WHERE species.species_name='Poultry'
"
)
);

$swine = mysqli_fetch_assoc(
mysqli_query(
$conn,
"
SELECT SUM(quantity) as total
FROM assets
LEFT JOIN species
ON assets.species_id = species.id
WHERE species.species_name='Swine'
"
)
);

$cattle = mysqli_fetch_assoc(
mysqli_query(
$conn,
"
SELECT SUM(quantity) as total
FROM assets
LEFT JOIN species
ON assets.species_id = species.id
WHERE species.species_name='Cattle'
"
)
);

$goat = mysqli_fetch_assoc(
mysqli_query(
$conn,
"
SELECT SUM(quantity) as total
FROM assets
LEFT JOIN species
ON assets.species_id = species.id
WHERE species.species_name='Goat'
"
)
);

$sheep = mysqli_fetch_assoc(
mysqli_query(
$conn,
"
SELECT SUM(quantity) as total
FROM assets
LEFT JOIN species
ON assets.species_id = species.id
WHERE species.species_name='Sheep'
"
)
);

/* ALL QUERIES HERE */

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="content">

    <div class="navbar-custom">

        <h4>
            Welcome, <?= $_SESSION['fullname']; ?>
        </h4>

        <div class="mt-3">

            <a href="../assets/create.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Asset
            </a>

            <a href="../transactions/create.php" class="btn btn-primary">
                <i class="fas fa-exchange-alt"></i> New Transaction
            </a>

            <a href="../reports/index.php" class="btn btn-dark">
                <i class="fas fa-file"></i> Reports
            </a>

        </div>

    </div>

    <div class="container-fluid mt-4">

        <div class="row">

            <!-- Total Livestock -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Total Livestock</h6>
                                <h3><?= $total_livestock['total'] ?? 0; ?></h3>
                            </div>
                            <div>
                                <i class="fas fa-paw fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Poultry -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Poultry</h6>
                                <h3><?= $poultry['total'] ?? 0; ?></h3>
                            </div>
                            <div>
                                <i class="fas fa-dove fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Swine -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-danger shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Swine</h6>
                                <h3><?= $swine['total'] ?? 0; ?></h3>
                            </div>
                            <div>
                                <i class="fas fa-piggy-bank fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cattle -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Cattle</h6>
                                <h3><?= $cattle['total'] ?? 0; ?></h3>
                            </div>
                            <div>
                                <i class="fas fa-cow fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Goat -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Goat</h6>
                                <h3><?= $goat['total'] ?? 0; ?></h3>
                            </div>
                            <div>
                                <i class="fas fa-paw fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sheep -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-secondary shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Sheep</h6>
                                <h3><?= $sheep['total'] ?? 0; ?></h3>
                            </div>
                            <div>
                                <i class="fas fa-cloud fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Chart -->
        <div class="card mt-4">

            <div class="card-header">
                Livestock Distribution
            </div>

            <div class="card-body">

                <div style="height:400px;">
                    <canvas id="livestockChart"></canvas>
                </div>

            </div>

        </div>

        <?php

        $logs = mysqli_query(
            $conn,
            "SELECT * FROM activity_logs
             ORDER BY id DESC
             LIMIT 5"
        );

        ?>

        <!-- Recent Activity -->
        <div class="card mt-4">

            <div class="card-header">
                Recent Activity
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>User</th>
                        <th>Action</th>
                    </tr>

                    <?php while($log = mysqli_fetch_assoc($logs)){ ?>

                    <tr>
                        <td><?= $log['fullname']; ?></td>
                        <td><?= $log['action']; ?></td>
                    </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('livestockChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Poultry',
            'Swine',
            'Cattle',
            'Goat',
            'Sheep'
        ],

        datasets: [{

            label: 'Total Animals',

            data: [
                <?= $poultry['total'] ?? 0; ?>,
                <?= $swine['total'] ?? 0; ?>,
                <?= $cattle['total'] ?? 0; ?>,
                <?= $goat['total'] ?? 0; ?>,
                <?= $sheep['total'] ?? 0; ?>
            ]

        }]

    },

    options: {
        responsive: true,
        maintainAspectRatio: false
    }

});

</script>

<?php include("../includes/footer.php"); ?>