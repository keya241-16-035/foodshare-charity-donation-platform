<?php
require_once "config/db_connect.php";

// Redirect already logged-in users
if (isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$page_title = "Register - FoodShare";
$errors = []; // Indexed array for validation errors
$name = $email = $phone = $address = $role = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs using PHP string functions
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Regex validation for name (3 to 50 letters and spaces)
    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $name)) {
        $errors[] = "Full Name must contain 3 to 50 letters and spaces only.";
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Regex validation for phone number
    if (!preg_match("/^[0-9+\-\s]{7,20}$/", $phone)) {
        $errors[] = "Phone number must be 7 to 20 digits (can include + or -).";
    }

    // Address validation
    if (strlen($address) < 5) {
        $errors[] = "Address must be at least 5 characters long.";
    }

    // Role validation (only donor or receiver can self-register)
    if ($role !== "donor" && $role !== "receiver") {
        $errors[] = "Please select a valid role (Donor or Receiver).";
    }

    // Regex validation for password (min 6 chars, at least 1 letter and 1 number)
    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d).{6,}$/", $password)) {
        $errors[] = "Password must be at least 6 characters with at least 1 letter and 1 number.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    // Prevent duplicate email using Prepared Statement
    if (empty($errors)) {
        $check_stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $errors[] = "This email is already registered. Please login instead.";
        }
        mysqli_stmt_close($check_stmt);
    }

    // Insert user with password hashing
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert_stmt, "ssssss", $name, $email, $hashed_password, $phone, $address, $role);

        if (mysqli_stmt_execute($insert_stmt)) {
            mysqli_stmt_close($insert_stmt);
            header("Location: " . BASE_URL . "/login.php?registered=1");
            exit();
        } else {
            $errors[] = "Something went wrong during registration. Please try again.";
        }
        mysqli_stmt_close($insert_stmt);
    }
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card p-4">
                <h3 class="text-center text-success fw-bold mb-2">Create Your Account</h3>
                <p class="text-center text-muted small mb-4">Join FoodShare as a Donor or Receiver</p>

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
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" placeholder="e.g. Rahim Uddin" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" placeholder="e.g. rahim@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>" placeholder="e.g. +8801712345678" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Your pickup or organization address" required><?php echo htmlspecialchars($address); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Register As</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Select Role --</option>
                            <option value="donor" <?php echo ($role === "donor") ? "selected" : ""; ?>>Donor (Share surplus food)</option>
                            <option value="receiver" <?php echo ($role === "receiver") ? "selected" : ""; ?>>Receiver / Charity (Request food)</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <div class="form-text">Min 6 chars, 1 letter &amp; 1 number</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Register</button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Already have an account? <a href="<?php echo BASE_URL; ?>/login.php" class="text-success fw-semibold">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
