<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("donor");

require_once "../models/donation_model.php";
require_once "../controllers/donation_controller.php";

$page_title = "Edit Donation - FoodShare";
$donor_id = (int)$_SESSION["user_id"];
$donation_id = (int)($_GET["id"] ?? 0);

// Ownership verification: fetch only if owned by logged-in donor
$donation = get_donor_donation_by_id($conn, $donation_id, $donor_id);
if (!$donation) {
    header("Location: " . BASE_URL . "/donor/my_donations.php");
    exit();
}

$categories = get_all_categories($conn);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $validation = validate_donation_input($_POST);
    $errors = $validation["errors"];
    $form = $validation["data"];

    if (empty($errors)) {
        $updated = update_donor_donation(
            $conn,
            $donation_id,
            $donor_id,
            $form["category_id"],
            $form["food_name"],
            $form["quantity"],
            $form["description"],
            $form["location"],
            $form["expiry_date"]
        );

        if ($updated) {
            header("Location: " . BASE_URL . "/donor/my_donations.php?updated=1");
            exit();
        } else {
            $errors[] = "Failed to update donation.";
        }
    } else {
        // Keep user's submitted values on error
        $donation["food_name"] = $form["food_name"];
        $donation["category_id"] = $form["category_id"];
        $donation["quantity"] = $form["quantity"];
        $donation["description"] = $form["description"];
        $donation["location"] = $form["location"];
        $donation["expiry_date"] = $form["expiry_date"];
    }
}

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="text-success fw-bold mb-0">Edit Donation</h3>
                    <a href="<?php echo BASE_URL; ?>/donor/my_donations.php" class="btn btn-outline-secondary btn-sm">Back</a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Food Name</label>
                        <input type="text" name="food_name" class="form-control" value="<?php echo htmlspecialchars($donation["food_name"]); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Food Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo (int)$cat["category_id"]; ?>" <?php echo ((int)$donation["category_id"] === (int)$cat["category_id"]) ? "selected" : ""; ?>>
                                        <?php echo htmlspecialchars($cat["category_name"]); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="text" name="quantity" class="form-control" value="<?php echo htmlspecialchars($donation["quantity"]); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($donation["description"]); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Pickup Location</label>
                            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($donation["location"]); ?>" required>
                        </div>

                        <div class="col-md-5 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" min="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($donation["expiry_date"]); ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Update Donation</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
