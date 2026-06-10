<div class="sidebar">

<div class="logo">
ADSSU-BAP
</div>

<a href="/ADSSU_BAP_SYSTEM/admin/dashboard.php">
<i class="fas fa-chart-line"></i>
 Dashboard
</a>

<a href="/ADSSU_BAP_SYSTEM/assets/index.php">
<i class="fas fa-paw"></i>
 Assets
</a>

<a href="/ADSSU_BAP_SYSTEM/transactions/index.php">
<i class="fas fa-arrow-right-arrow-left"></i>
 Transactions
</a>

<a href="/ADSSU_BAP_SYSTEM/reports/index.php">
<i class="fas fa-file"></i>
 Reports
</a>

<?php if($_SESSION['role']=="Admin"){ ?>

<a href="/ADSSU_BAP_SYSTEM/users/index.php">
<i class="fas fa-users"></i>
 User Management
</a>

<a href="/ADSSU_BAP_SYSTEM/logs/index.php">
<i class="fas fa-history"></i>
 Activity Logs
</a>

<?php } ?>

<a href="/ADSSU_BAP_SYSTEM/logout.php">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>