<?php
require_once "config/db_connect.php";

$page_title = "Home - FoodShare";

// Fetch up to 3 latest available, non-expired food donations
$sql = "SELECT d.donation_id, d.food_name, d.quantity, d.location, d.expiry_date, c.category_name, u.name AS donor_name
        FROM donations d
        JOIN categories c ON d.category_id = c.category_id
        JOIN users u ON d.donor_id = u.user_id
        WHERE d.status = 'available' AND d.expiry_date >= CURDATE()
        ORDER BY d.created_at DESC
        LIMIT 3";
$available_result = mysqli_query($conn, $sql);

// Indexed array of associative arrays for "How It Works" steps
$how_it_works = [
    [
        "icon" => "bi-plus-circle",
        "title" => "1. Donor Lists Food",
        "desc" => "Donors post surplus food with quantity, pickup location, and expiry date."
    ],
    [
        "icon" => "bi-hand-index-thumb",
        "title" => "2. Receiver Requests",
        "desc" => "Registered charities and receivers browse available food and send a request."
    ],
    [
        "icon" => "bi-check2-circle",
        "title" => "3. Admin Approves & Delivers",
        "desc" => "Admin verifies requests so surplus food reaches people in need safely."
    ]
];

include "includes/header.php";
include "includes/navbar.php";
?>

<?php if (isset($_GET["error"]) && $_GET["error"] === "unauthorized"): ?>
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show">
            Access denied! You do not have permission to view that page.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<!-- 1. Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">Share Surplus Food, Feed Someone in Need</h1>
                <p class="lead mb-4">
                    FoodShare connects generous donors with local charities and receivers—reducing food waste and fighting hunger together.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-light text-success btn-lg fw-semibold">
                        <i class="bi bi-box-seam me-1"></i> Donate Food
                    </a>
                    <a href="<?php echo BASE_URL; ?>/receiver/available_food.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-search me-1"></i> Browse Available Food
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="<?php echo BASE_URL; ?>/assets/images/hero-food.svg" alt="FoodShare Basket" class="img-fluid" style="max-height: 300px;">
            </div>
        </div>
    </div>
</section>

<!-- 2. About FoodShare Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <h2 class="fw-bold text-success mb-3">About FoodShare</h2>
                <p class="text-muted">
                    Every day, good surplus food from homes, restaurants, and events goes to waste while many families struggle to find a meal.
                </p>
                <p class="text-muted mb-3">
                    FoodShare provides a simple, transparent bridge between food donors and verified charity organizations so fresh food is shared quickly and safely.
                </p>
                <a href="<?php echo BASE_URL; ?>/about.php" class="btn btn-outline-success">Learn More About Us</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="<?php echo BASE_URL; ?>/assets/images/food-card.svg" alt="Fresh Surplus Food" class="img-fluid rounded-4 shadow-sm" style="max-height: 230px;">
            </div>
        </div>
    </div>
</section>

<!-- 3. How It Works Section (using a for loop) -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">How It Works</h2>
            <p class="text-muted">Simple 3-step process for donors and receivers</p>
        </div>

        <div class="row g-4 text-center">
            <?php for ($i = 0; $i < count($how_it_works); $i++): ?>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="step-icon mx-auto">
                            <i class="bi <?php echo htmlspecialchars($how_it_works[$i]["icon"]); ?>"></i>
                        </div>
                        <h5 class="fw-bold"><?php echo htmlspecialchars($how_it_works[$i]["title"]); ?></h5>
                        <p class="text-muted mb-0"><?php echo htmlspecialchars($how_it_works[$i]["desc"]); ?></p>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- 4. Available Food Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-success mb-1">Latest Available Food</h2>
                <p class="text-muted mb-0">Recently posted surplus food ready for collection</p>
            </div>
            <a href="<?php echo BASE_URL; ?>/receiver/available_food.php" class="btn btn-outline-success btn-sm">View All</a>
        </div>

        <div class="row g-4">
            <?php
            $category_images = [
                "Cooked Food" => "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80",
                "Dry Food" => "https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80",
                "Bakery & Snacks" => "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80",
                "Fruits & Vegetables" => "https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&w=600&q=80",
                "Beverages" => "https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=600&q=80"
            ];
            $fallback_img = BASE_URL . "/assets/images/food-card.svg";
            ?>
            <?php if ($available_result && mysqli_num_rows($available_result) > 0): ?>
                <?php while ($food = mysqli_fetch_assoc($available_result)): ?>
                    <?php
                    $cat_name = $food["category_name"];
                    $card_img = isset($category_images[$cat_name]) ? $category_images[$cat_name] : $fallback_img;
                    ?>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <img src="<?php echo htmlspecialchars($card_img); ?>" class="food-card-img" alt="<?php echo htmlspecialchars($food["food_name"]); ?>" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallback_img); ?>';">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-success-subtle text-success"><?php echo htmlspecialchars($food["category_name"]); ?></span>
                                    <small class="text-muted">Exp: <?php echo htmlspecialchars($food["expiry_date"]); ?></small>
                                </div>
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($food["food_name"]); ?></h5>
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-box me-1"></i> Quantity: <?php echo htmlspecialchars($food["quantity"]); ?>
                                </p>
                                <p class="card-text small text-muted mb-3">
                                    <i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($food["location"]); ?>
                                </p>
                                <a href="<?php echo BASE_URL; ?>/receiver/food_details.php?id=<?php echo (int)$food["donation_id"]; ?>" class="btn btn-success btn-sm mt-auto">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-success text-center mb-0">
                        No available food donations right now. Check back soon or register as a Donor to share food!
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 5. Why Choose FoodShare Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-success">Why Choose FoodShare?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <h5 class="fw-bold text-success"><i class="bi bi-shield-check me-2"></i>Verified Process</h5>
                    <p class="text-muted mb-0">Admin reviews and approves collection requests to ensure food goes to genuine receivers.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <h5 class="fw-bold text-success"><i class="bi bi-clock-history me-2"></i>Fast &amp; Easy</h5>
                    <p class="text-muted mb-0">Posting surplus food or submitting a food request takes less than a minute.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <h5 class="fw-bold text-success"><i class="bi bi-recycle me-2"></i>Zero Food Waste</h5>
                    <p class="text-muted mb-0">Helps communities reduce edible food waste while supporting people in need.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Call to Action Section -->
<section class="py-5 bg-success text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Ready to Share a Meal Today?</h2>
        <p class="lead mb-4">Join FoodShare as a Donor or Charity Receiver and help build a hunger-free community.</p>
        <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-light text-success btn-lg fw-semibold px-4">
            Create Free Account
        </a>
    </div>
</section>

<?php include "includes/footer.php"; ?>
