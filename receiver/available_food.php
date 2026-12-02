<?php
require_once "../config/db_connect.php";
require_once "../models/donation_model.php";

$page_title = "Available Food - FoodShare";
$categories = get_all_categories($conn);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="text-success fw-bold">Available Food Donations</h2>
        <p class="text-muted">Browse fresh surplus food shared by donors (loaded dynamically via PHP JSON API &amp; Fetch API)</p>
    </div>

    <!-- Search & Category Filter Form -->
    <div class="card p-3 mb-4">
        <form id="food-filter-form" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" id="search-input" class="form-control" placeholder="Search by food name or location...">
            </div>
            <div class="col-md-4">
                <select id="category-filter" class="form-select">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat["category_id"]; ?>">
                            <?php echo htmlspecialchars($cat["category_name"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Food Cards Container (Populated by assets/js/script.js via Fetch API) -->
    <div id="food-list-container" class="row g-4" data-base-url="<?php echo htmlspecialchars(BASE_URL); ?>"></div>
</div>

<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
<?php include "../includes/footer.php"; ?>
