<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("donor");

require_once "../models/donation_model.php";
require_once "../controllers/donation_controller.php";

$page_title = "Donor Dashboard - FoodShare";
$donor_id = (int)$_SESSION["user_id"];
$donations = get_donations_by_donor($conn, $donor_id);

// Calculate donor stats using loop and associative array
$stats = [
    "total" => count($donations),
    "available" => 0,
    "requested" => 0,
    "completed" => 0
];

foreach ($donations as $d) {
    if ($d["status"] === "available") {
        $stats["available"]++;
    } elseif ($d["status"] === "requested") {
        $stats["requested"]++;
    } elseif ($d["status"] === "completed") {
        $stats["completed"]++;
    }
}

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="text-success fw-bold mb-1">Donor Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo BASE_URL; ?>/donor/add_donation.php" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Add Donation
            </a>
            <a href="<?php echo BASE_URL; ?>/donor/my_donations.php" class="btn btn-outline-success">
                <i class="bi bi-list-ul me-1"></i> My Donations
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Total Donations</small>
                <h3 class="fw-bold text-success mb-0"><?php echo $stats["total"]; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Available</small>
                <h3 class="fw-bold text-success mb-0"><?php echo $stats["available"]; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Requested</small>
                <h3 class="fw-bold text-warning mb-0"><?php echo $stats["requested"]; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Completed</small>
                <h3 class="fw-bold text-primary mb-0"><?php echo $stats["completed"]; ?></h3>
            </div>
        </div>
    </div>

    <!-- MVC View for Recent/All Donations -->
    <?php include "../views/donation_list_view.php"; ?>
</div>

<?php include "../includes/footer.php"; ?>
