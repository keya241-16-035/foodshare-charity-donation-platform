<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("receiver");

$page_title = "My Requests - FoodShare";
$receiver_id = (int)$_SESSION["user_id"];

$sql = "SELECT r.*, d.food_name, d.quantity, d.location, d.expiry_date, u.name AS donor_name, u.phone AS donor_phone
        FROM requests r
        JOIN donations d ON r.donation_id = d.donation_id
        JOIN users u ON d.donor_id = u.user_id
        WHERE r.receiver_id = ?
        ORDER BY r.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $receiver_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$requests = [];
while ($row = mysqli_fetch_assoc($result)) {
    $requests[] = $row;
}
mysqli_stmt_close($stmt);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-success fw-bold mb-0">My Food Collection Requests</h3>
            <a href="<?php echo BASE_URL; ?>/receiver/available_food.php" class="btn btn-success btn-sm">
                <i class="bi bi-search me-1"></i> Find More Food
            </a>
        </div>

        <?php if (!empty($requests)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Food Name</th>
                            <th>Quantity</th>
                            <th>Pickup Location</th>
                            <th>Donor Contact</th>
                            <th>My Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sl = 1; ?>
                        <?php foreach ($requests as $req): ?>
                            <?php
                            $badge = "bg-warning text-dark";
                            if ($req["request_status"] === "approved") {
                                $badge = "bg-success";
                            } elseif ($req["request_status"] === "rejected") {
                                $badge = "bg-danger";
                            }
                            ?>
                            <tr>
                                <td><?php echo $sl++; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($req["food_name"]); ?></td>
                                <td><?php echo htmlspecialchars($req["quantity"]); ?></td>
                                <td><?php echo htmlspecialchars($req["location"]); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($req["donor_name"]); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($req["donor_phone"]); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($req["request_message"]); ?></td>
                                <td>
                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo htmlspecialchars(ucfirst($req["request_status"])); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                You have not submitted any food requests yet.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
