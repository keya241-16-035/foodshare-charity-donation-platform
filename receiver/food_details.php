<?php
require_once "../config/db_connect.php";

$page_title = "Food Details - FoodShare";
$donation_id = (int)($_GET["id"] ?? 0);

if ($donation_id <= 0) {
    header("Location: " . BASE_URL . "/receiver/available_food.php");
    exit();
}

// Fetch full donation details
$sql = "SELECT d.*, c.category_name, u.name AS donor_name, u.phone AS donor_phone
        FROM donations d
        JOIN categories c ON d.category_id = c.category_id
        JOIN users u ON d.donor_id = u.user_id
        WHERE d.donation_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $donation_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$food = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$food) {
    header("Location: " . BASE_URL . "/receiver/available_food.php");
    exit();
}

$is_expired = ($food["expiry_date"] < date("Y-m-d"));
$is_available = ($food["status"] === "available" && !$is_expired);

$error = "";
$success = "";

// Handle Request Submission (only logged-in receivers)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "receiver") {
        $error = "Only logged-in Receivers can submit a food request.";
    } elseif (!$is_available) {
        $error = "This food donation is expired or no longer available.";
    } else {
        $receiver_id = (int)$_SESSION["user_id"];
        $request_message = trim($_POST["request_message"] ?? "");

        if (strlen($request_message) < 5) {
            $error = "Please enter a short message (at least 5 characters) explaining your request.";
        } else {
            // Check duplicate request from same receiver
            $dup_stmt = mysqli_prepare($conn, "SELECT request_id FROM requests WHERE donation_id = ? AND receiver_id = ?");
            mysqli_stmt_bind_param($dup_stmt, "ii", $donation_id, $receiver_id);
            mysqli_stmt_execute($dup_stmt);
            mysqli_stmt_store_result($dup_stmt);

            if (mysqli_stmt_num_rows($dup_stmt) > 0) {
                $error = "You have already submitted a request for this food donation.";
                mysqli_stmt_close($dup_stmt);
            } else {
                mysqli_stmt_close($dup_stmt);

                // Insert request
                $req_stmt = mysqli_prepare($conn, "INSERT INTO requests (donation_id, receiver_id, request_message) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($req_stmt, "iis", $donation_id, $receiver_id, $request_message);

                if (mysqli_stmt_execute($req_stmt)) {
                    mysqli_stmt_close($req_stmt);

                    // Update donation status to 'requested'
                    $upd_stmt = mysqli_prepare($conn, "UPDATE donations SET status = 'requested' WHERE donation_id = ? AND status = 'available'");
                    mysqli_stmt_bind_param($upd_stmt, "i", $donation_id);
                    mysqli_stmt_execute($upd_stmt);
                    mysqli_stmt_close($upd_stmt);

                    $success = "Your food request has been sent! Admin will review it shortly.";
                    $food["status"] = "requested";
                    $is_available = false;
                } else {
                    mysqli_stmt_close($req_stmt);
                    $error = "Could not submit request. Please try again.";
                }
            }
        }
    }
}

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container py-5">
    <a href="<?php echo BASE_URL; ?>/receiver/available_food.php" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Available Food
    </a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-success-subtle text-success px-3 py-2"><?php echo htmlspecialchars($food["category_name"]); ?></span>
                    <span class="badge <?php echo $is_available ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo $is_expired ? "Expired" : htmlspecialchars(ucfirst($food["status"])); ?>
                    </span>
                </div>

                <h2 class="fw-bold text-success mb-3"><?php echo htmlspecialchars($food["food_name"]); ?></h2>
                <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($food["description"])); ?></p>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0"><strong>Quantity:</strong> <?php echo htmlspecialchars($food["quantity"]); ?></li>
                    <li class="list-group-item px-0"><strong>Pickup Location:</strong> <?php echo htmlspecialchars($food["location"]); ?></li>
                    <li class="list-group-item px-0"><strong>Expiry Date:</strong> <?php echo htmlspecialchars($food["expiry_date"]); ?></li>
                    <li class="list-group-item px-0"><strong>Donor Name:</strong> <?php echo htmlspecialchars($food["donor_name"]); ?></li>
                    <li class="list-group-item px-0"><strong>Donor Contact:</strong> <?php echo htmlspecialchars($food["donor_phone"]); ?></li>
                </ul>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4">
                <h4 class="fw-bold text-success mb-3">Request This Food</h4>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                        <div class="mt-2">
                            <a href="<?php echo BASE_URL; ?>/receiver/my_requests.php" class="btn btn-sm btn-success">View My Requests</a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!$is_available): ?>
                    <div class="alert alert-warning mb-0">
                        <?php echo $is_expired ? "This food has expired and cannot be requested." : "This donation is currently unavailable for new requests."; ?>
                    </div>
                <?php elseif (!isset($_SESSION["user_id"])): ?>
                    <p class="text-muted">Please login with a Receiver account to request this food donation.</p>
                    <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-success w-100">Login to Request</a>
                <?php elseif ($_SESSION["user_role"] !== "receiver"): ?>
                    <div class="alert alert-info mb-0">
                        Only <strong>Receiver</strong> accounts can submit food requests.
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Message to Donor / Admin</label>
                            <textarea name="request_message" class="form-control" rows="4" placeholder="Mention your charity/organization name and pickup plan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            <i class="bi bi-send me-1"></i> Send Collection Request
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
