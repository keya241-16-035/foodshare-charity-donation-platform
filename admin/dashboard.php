<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("admin");

$page_title = "Admin Dashboard - FoodShare";

// Fetch dashboard counts
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))["total"];
$total_donations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM donations"))["total"];
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests"))["total"];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE request_status = 'pending'"))["total"];

// Fetch recent 5 requests
$recent_sql = "SELECT r.request_id, r.request_status, r.created_at, d.food_name, u.name AS receiver_name
               FROM requests r
               JOIN donations d ON r.donation_id = d.donation_id
               JOIN users u ON r.receiver_id = u.user_id
               ORDER BY r.created_at DESC
               LIMIT 5";
$recent_result = mysqli_query($conn, $recent_sql);

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="text-success fw-bold mb-1">Admin Dashboard</h2>
            <p class="text-muted mb-0">Manage users, food donations, and collection requests</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo BASE_URL; ?>/admin/users.php" class="btn btn-outline-success">Manage Users</a>
            <a href="<?php echo BASE_URL; ?>/admin/donations.php" class="btn btn-outline-success">Manage Donations</a>
            <a href="<?php echo BASE_URL; ?>/admin/requests.php" class="btn btn-success">Manage Requests</a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Total Users</small>
                <h3 class="fw-bold text-success mb-0"><?php echo (int)$total_users; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Total Donations</small>
                <h3 class="fw-bold text-success mb-0"><?php echo (int)$total_donations; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Total Requests</small>
                <h3 class="fw-bold text-primary mb-0"><?php echo (int)$total_requests; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 stat-card">
                <small class="text-muted">Pending Requests</small>
                <h3 class="fw-bold text-warning mb-0"><?php echo (int)$pending_requests; ?></h3>
            </div>
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-success fw-bold mb-0">Recent Food Requests</h4>
            <a href="<?php echo BASE_URL; ?>/admin/requests.php" class="btn btn-sm btn-outline-success">View All</a>
        </div>

        <?php if ($recent_result && mysqli_num_rows($recent_result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Food Name</th>
                            <th>Receiver</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($recent_result)): ?>
                            <tr>
                                <td class="fw-semibold"><?php echo htmlspecialchars($row["food_name"]); ?></td>
                                <td><?php echo htmlspecialchars($row["receiver_name"]); ?></td>
                                <td>
                                    <span class="badge <?php echo $row["request_status"] === "approved" ? "bg-success" : ($row["request_status"] === "rejected" ? "bg-danger" : "bg-warning text-dark"); ?>">
                                        <?php echo htmlspecialchars(ucfirst($row["request_status"])); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0">No food requests submitted yet.</div>
        <?php endif; ?>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
