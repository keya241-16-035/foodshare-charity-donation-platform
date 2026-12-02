<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("receiver");

$page_title = "Receiver Dashboard - FoodShare";
$receiver_id = (int)$_SESSION["user_id"];

// Available food count
$avail_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM donations WHERE status = 'available' AND expiry_date >= CURDATE()");
$available_count = mysqli_fetch_assoc($avail_res)["total"];

// Fetch receiver's requests
$sql = "SELECT r.*, d.food_name, d.quantity, d.location
        FROM requests r
        JOIN donations d ON r.donation_id = d.donation_id
        WHERE r.receiver_id = ?
        ORDER BY r.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $receiver_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$requests = [];
$pending = 0;
$approved = 0;

while ($row = mysqli_fetch_assoc($res)) {
    $requests[] = $row;
    if ($row["request_status"] === "pending") {
        $pending++;
    } elseif ($row["request_status"] === "approved") {
        $approved++;
    }
}
mysqli_stmt_close($stmt);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="text-success fw-bold mb-1">Receiver Dashboard</h2>
            <p class="text-muted mb-0">Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo BASE_URL; ?>/receiver/available_food.php" class="btn btn-success">
                <i class="bi bi-search me-1"></i> Browse Available Food
            </a>
            <a href="<?php echo BASE_URL; ?>/receiver/my_requests.php" class="btn btn-outline-success">
                <i class="bi bi-card-checklist me-1"></i> My Requests
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Available Food Now</small>
                <h3 class="fw-bold text-success mb-0"><?php echo (int)$available_count; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">My Total Requests</small>
                <h3 class="fw-bold text-success mb-0"><?php echo count($requests); ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Pending Requests</small>
                <h3 class="fw-bold text-warning mb-0"><?php echo $pending; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Approved Requests</small>
                <h3 class="fw-bold text-primary mb-0"><?php echo $approved; ?></h3>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <h4 class="text-success fw-bold mb-3">Recent Food Requests</h4>
        <?php if (!empty($requests)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Food Name</th>
                            <th>Quantity</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Requested On</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td class="fw-semibold"><?php echo htmlspecialchars($req["food_name"]); ?></td>
                                <td><?php echo htmlspecialchars($req["quantity"]); ?></td>
                                <td><?php echo htmlspecialchars($req["location"]); ?></td>
                                <td><span class="badge <?php echo $badge; ?>"><?php echo htmlspecialchars(ucfirst($req["request_status"])); ?></span></td>
                                <td><?php echo htmlspecialchars($req["created_at"]); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                You haven't requested any food yet. <a href="<?php echo BASE_URL; ?>/receiver/available_food.php" class="alert-link">Browse available food</a>.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
