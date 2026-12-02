<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("admin");

$page_title = "Manage Requests - FoodShare";
$message = "";

// Handle Approve or Reject request action
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["request_id"], $_POST["donation_id"], $_POST["action"])) {
    $request_id = (int)$_POST["request_id"];
    $donation_id = (int)$_POST["donation_id"];
    $action = $_POST["action"];

    if ($action === "approve") {
        // 1. Mark request as approved
        $stmt1 = mysqli_prepare($conn, "UPDATE requests SET request_status = 'approved' WHERE request_id = ?");
        mysqli_stmt_bind_param($stmt1, "i", $request_id);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);

        // 2. Mark donation as completed
        $stmt2 = mysqli_prepare($conn, "UPDATE donations SET status = 'completed' WHERE donation_id = ?");
        mysqli_stmt_bind_param($stmt2, "i", $donation_id);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        $message = "Request approved and donation marked as completed.";
    } elseif ($action === "reject") {
        // 1. Mark request as rejected
        $stmt1 = mysqli_prepare($conn, "UPDATE requests SET request_status = 'rejected' WHERE request_id = ?");
        mysqli_stmt_bind_param($stmt1, "i", $request_id);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);

        // 2. Make donation available again if it was requested
        $stmt2 = mysqli_prepare($conn, "UPDATE donations SET status = 'available' WHERE donation_id = ? AND status = 'requested'");
        mysqli_stmt_bind_param($stmt2, "i", $donation_id);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        $message = "Request rejected and donation set back to available.";
    }
}

$sql = "SELECT r.*, d.food_name, d.quantity, d.location,
               rec.name AS receiver_name, rec.phone AS receiver_phone,
               don.name AS donor_name
        FROM requests r
        JOIN donations d ON r.donation_id = d.donation_id
        JOIN users rec ON r.receiver_id = rec.user_id
        JOIN users don ON d.donor_id = don.user_id
        ORDER BY r.created_at DESC";
$requests_result = mysqli_query($conn, $sql);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-success fw-bold mb-0">Manage Food Requests</h3>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
        </div>

        <?php if ($requests_result && mysqli_num_rows($requests_result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Food Name</th>
                            <th>Donor</th>
                            <th>Receiver</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($req = mysqli_fetch_assoc($requests_result)): ?>
                            <?php
                            $badge = "bg-warning text-dark";
                            if ($req["request_status"] === "approved") {
                                $badge = "bg-success";
                            } elseif ($req["request_status"] === "rejected") {
                                $badge = "bg-danger";
                            }
                            ?>
                            <tr>
                                <td><?php echo (int)$req["request_id"]; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($req["food_name"]); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($req["quantity"]); ?> | <?php echo htmlspecialchars($req["location"]); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($req["donor_name"]); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($req["receiver_name"]); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($req["receiver_phone"]); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($req["request_message"]); ?></td>
                                <td>
                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo htmlspecialchars(ucfirst($req["request_status"])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($req["request_status"] === "pending"): ?>
                                        <div class="d-flex gap-1">
                                            <form method="POST" action="">
                                                <input type="hidden" name="request_id" value="<?php echo (int)$req["request_id"]; ?>">
                                                <input type="hidden" name="donation_id" value="<?php echo (int)$req["donation_id"]; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                            </form>
                                            <form method="POST" action="">
                                                <input type="hidden" name="request_id" value="<?php echo (int)$req["request_id"]; ?>">
                                                <input type="hidden" name="donation_id" value="<?php echo (int)$req["donation_id"]; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">Reviewed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0">No requests found.</div>
        <?php endif; ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
