<?php
require_once "../config/db_connect.php";
require_once "../includes/auth_check.php";
check_role("admin");

$page_title = "Manage Users - FoodShare";
$message = "";
$admin_id = (int)$_SESSION["user_id"];

// Handle user deletion (prevent admin from deleting own account)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_user_id"])) {
    $delete_user_id = (int)$_POST["delete_user_id"];
    if ($delete_user_id === $admin_id) {
        $message = "You cannot delete your own admin account.";
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $delete_user_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "User deleted successfully.";
        } else {
            $message = "Failed to delete user.";
        }
        mysqli_stmt_close($stmt);
    }
}

$users_result = mysqli_query($conn, "SELECT user_id, name, email, phone, address, role, created_at FROM users ORDER BY created_at DESC");

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-success fw-bold mb-0">Manage Registered Users</h3>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td><?php echo (int)$user["user_id"]; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($user["name"]); ?></td>
                            <td><?php echo htmlspecialchars($user["email"]); ?></td>
                            <td><?php echo htmlspecialchars($user["phone"]); ?></td>
                            <td>
                                <span class="badge <?php echo $user["role"] === "admin" ? "bg-dark" : ($user["role"] === "donor" ? "bg-success" : "bg-primary"); ?>">
                                    <?php echo htmlspecialchars(ucfirst($user["role"])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($user["created_at"]); ?></td>
                            <td>
                                <?php if ((int)$user["user_id"] !== $admin_id): ?>
                                    <form method="POST" action="" onsubmit="return confirm('Delete this user? All their donations/requests will also be removed.');">
                                        <input type="hidden" name="delete_user_id" value="<?php echo (int)$user["user_id"]; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Current Admin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
