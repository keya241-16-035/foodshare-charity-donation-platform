<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("admin");

require_once "../controllers/donation_controller.php";

$page_title = "Manage Donations - FoodShare";
$message = "";

// Handle donation status update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"], $_POST["donation_id"], $_POST["status"])) {
    $donation_id = (int)$_POST["donation_id"];
    $status = trim($_POST["status"]);
    $allowed_statuses = ["available", "requested", "completed", "expired"];

    if (in_array($status, $allowed_statuses, true)) {
        $stmt = mysqli_prepare($conn, "UPDATE donations SET status = ? WHERE donation_id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $donation_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Donation status updated successfully.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle donation deletion
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_donation_id"])) {
    $delete_id = (int)$_POST["delete_donation_id"];
    $stmt = mysqli_prepare($conn, "DELETE FROM donations WHERE donation_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "Donation deleted successfully.";
    }
    mysqli_stmt_close($stmt);
}

$sql = "SELECT d.*, c.category_name, u.name AS donor_name
        FROM donations d
        JOIN categories c ON d.category_id = c.category_id
        JOIN users u ON d.donor_id = u.user_id
        ORDER BY d.created_at DESC";
$donations_result = mysqli_query($conn, $sql);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-success fw-bold mb-0">Manage All Donations</h3>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
        </div>

        <?php if ($donations_result && mysqli_num_rows($donations_result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Food Name</th>
                            <th>Donor</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th>Update Status</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($donations_result)): ?>
                            <tr>
                                <td><?php echo (int)$d["donation_id"]; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($d["food_name"]); ?></td>
                                <td><?php echo htmlspecialchars($d["donor_name"]); ?></td>
                                <td><?php echo htmlspecialchars($d["category_name"]); ?></td>
                                <td><?php echo htmlspecialchars($d["quantity"]); ?></td>
                                <td><?php echo htmlspecialchars($d["expiry_date"]); ?></td>
                                <td>
                                    <span class="badge <?php echo get_status_badge_class($d["status"]); ?>">
                                        <?php echo htmlspecialchars(ucfirst($d["status"])); ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="" class="d-flex gap-1">
                                        <input type="hidden" name="donation_id" value="<?php echo (int)$d["donation_id"]; ?>">
                                        <select name="status" class="form-select form-select-sm" style="width: 125px;">
                                            <option value="available" <?php echo ($d["status"] === "available") ? "selected" : ""; ?>>Available</option>
                                            <option value="requested" <?php echo ($d["status"] === "requested") ? "selected" : ""; ?>>Requested</option>
                                            <option value="completed" <?php echo ($d["status"] === "completed") ? "selected" : ""; ?>>Completed</option>
                                            <option value="expired" <?php echo ($d["status"] === "expired") ? "selected" : ""; ?>>Expired</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-success btn-sm">Save</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="" onsubmit="return confirm('Delete this donation?');">
                                        <input type="hidden" name="delete_donation_id" value="<?php echo (int)$d["donation_id"]; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0">No donations found.</div>
        <?php endif; ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
