<?php
require_once "config/db_connect.php";

if (isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$page_title = "Login - FoodShare";
$error = "";
$email = isset($_COOKIE["remember_email"]) ? $_COOKIE["remember_email"] : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $remember_me = isset($_POST["remember_me"]);

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // Fetch user safely with Prepared Statement
        $stmt = mysqli_prepare($conn, "SELECT user_id, name, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user["password"])) {
            // Prevent Session Fixation
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];
            $_SESSION["last_activity"] = time();

            // Set or clear Remember Email cookie with HttpOnly & Secure (if HTTPS) flags
            $is_https = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off");
            if ($remember_me) {
                setcookie("remember_email", $email, [
                    "expires" => time() + (86400 * 7),
                    "path" => "/",
                    "httponly" => true,
                    "secure" => $is_https,
                    "samesite" => "Lax"
                ]);
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            // Role-based redirect
            if ($user["role"] === "admin") {
                header("Location: " . BASE_URL . "/admin/dashboard.php");
            } elseif ($user["role"] === "donor") {
                header("Location: " . BASE_URL . "/donor/dashboard.php");
            } else {
                header("Location: " . BASE_URL . "/receiver/dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4">
                <h3 class="text-center text-success fw-bold mb-2">Welcome Back</h3>
                <p class="text-center text-muted small mb-4">Login to your FoodShare account</p>

                <?php if (isset($_GET["registered"])): ?>
                    <div class="alert alert-success">Registration successful! Please login.</div>
                <?php endif; ?>
                <?php if (isset($_GET["timeout"])): ?>
                    <div class="alert alert-warning">Session expired due to inactivity. Please login again.</div>
                <?php endif; ?>
                <?php if (isset($_GET["logged_out"])): ?>
                    <div class="alert alert-info">You have been logged out successfully.</div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember_me" id="rememberMe" <?php echo isset($_COOKIE["remember_email"]) ? "checked" : ""; ?>>
                        <label class="form-check-label small" for="rememberMe">Remember my email (7 days)</label>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Login</button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Don't have an account? <a href="<?php echo BASE_URL; ?>/register.php" class="text-success fw-semibold">Register here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
