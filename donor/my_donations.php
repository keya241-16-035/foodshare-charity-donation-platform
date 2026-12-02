<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("donor");

require_once "../models/donation_model.php";
require_once "../controllers/donation_controller.php";

$page_title = "My Donations - FoodShare";
$donor_id = (int)$_SESSION["user_id"];
$message = "";

// Handle Delete Donation (with ownership verification)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $delete_id = (int)$_POST["delete_id"];
    if (delete_donor_donation($conn, $delete_id, $donor_id)) {
        $message = "Donation deleted successfully.";
    } else {
        $message = "Could not delete donation or unauthorized access.";
    }
}

$donations = get_donations_by_donor($conn, $donor_id);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <?php if (isset($_GET["added"])): ?>
        <div class="alert alert-success">Food donation added successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET["updated"])): ?>
        <div class="alert alert-success">Food donation updated successfully!</div>
    <?php endif; ?>
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- Render Donation List using MVC View -->
    <?php include "../views/donation_list_view.php"; ?>
</div>

<?php include "../includes/footer.php"; ?>
