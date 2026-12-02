<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("donor");

require_once "../models/donation_model.php";
require_once "../controllers/donation_controller.php";

$page_title = "Add Donation - FoodShare";
$donor_id = (int)$_SESSION["user_id"];
$categories = get_all_categories($conn);
$errors = [];
$form = [
    "food_name" => "",
    "category_id" => "",
    "quantity" => "",
    "description" => "",
    "location" => "",
    "expiry_date" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $validation = validate_donation_input($_POST);
    $errors = $validation["errors"];
    $form = $validation["data"];

    if (empty($errors)) {
        $inserted = insert_donation(
            $conn,
            $donor_id,
            $form["category_id"],
            $form["food_name"],
            $form["quantity"],
            $form["description"],
            $form["location"],
            $form["expiry_date"]
        );

        if ($inserted) {
            header("Location: " . BASE_URL . "/donor/my_donations.php?added=1");
            exit();
        } else {
            $errors[] = "Failed to add donation. Please try again.";
        }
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
                    <h3 class="text-success fw-bold mb-0">Add Food Donation</h3>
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
                        <input type="text" name="food_name" class="form-control" value="<?php echo htmlspecialchars($form["food_name"]); ?>" placeholder="e.g. Chicken Biryani Packets" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Food Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo (int)$cat["category_id"]; ?>" <?php echo ((int)$form["category_id"] === (int)$cat["category_id"]) ? "selected" : ""; ?>>
                                        <?php echo htmlspecialchars($cat["category_name"]); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="text" name="quantity" class="form-control" value="<?php echo htmlspecialchars($form["quantity"]); ?>" placeholder="e.g. 20 Packets or 5 kg" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Freshly cooked today, packed hygienically..." required><?php echo htmlspecialchars($form["description"]); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Pickup Location</label>
                            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($form["location"]); ?>" placeholder="e.g. Dhanmondi 27, Dhaka" required>
                        </div>

                        <div class="col-md-5 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" min="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($form["expiry_date"]); ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Post Food Donation</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
