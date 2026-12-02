<?php
require_once "config/db_connect.php";

$page_title = "About Us - FoodShare";

// Fetch simple live counts from database
$donor_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'donor'"))["total"];
$receiver_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'receiver'"))["total"];
$donation_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM donations"))["total"];

include "includes/header.php";
include "includes/navbar.php";
?>

<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="fw-bold text-success mb-3">About FoodShare</h1>
                <p class="lead text-muted">
                    FoodShare is a charity and surplus food donation management platform built to reduce food waste and support needy communities.
                </p>
                <p class="text-muted">
                    Whether it is extra food from a family gathering, a restaurant, or a community event, donors can list available items with clear pickup locations and expiry dates. Charities and receivers can easily browse and request those donations.
                </p>
            </div>
            <div class="col-lg-5 text-center">
                <img src="<?php echo BASE_URL; ?>/assets/images/food-card.svg" alt="About FoodShare" class="img-fluid rounded-4 shadow-sm" style="max-height: 240px;">
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center mb-5">
            <div class="col-md-4">
                <div class="card p-4 stat-card">
                    <h2 class="fw-bold text-success"><?php echo (int)$donor_count; ?></h2>
                    <p class="text-muted mb-0">Registered Donors</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 stat-card">
                    <h2 class="fw-bold text-success"><?php echo (int)$receiver_count; ?></h2>
                    <p class="text-muted mb-0">Registered Receivers</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 stat-card">
                    <h2 class="fw-bold text-success"><?php echo (int)$donation_count; ?></h2>
                    <p class="text-muted mb-0">Total Donations Shared</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <h4 class="fw-bold text-success mb-2"><i class="bi bi-bullseye me-2"></i>Our Mission</h4>
                    <p class="text-muted mb-0">
                        To make donating surplus food simple, safe, and accessible so no edible meal goes to waste while people nearby go hungry.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <h4 class="fw-bold text-success mb-2"><i class="bi bi-eye me-2"></i>Our Vision</h4>
                    <p class="text-muted mb-0">
                        A compassionate community where donors, charity volunteers, and receivers work together to eliminate hunger and food waste.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
