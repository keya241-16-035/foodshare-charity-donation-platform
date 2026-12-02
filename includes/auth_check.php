<?php
// Ensure user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

// Session Timeout after 30 minutes (1800 seconds) of inactivity
$timeout_duration = 1800;
if (isset($_SESSION["last_activity"]) && (time() - $_SESSION["last_activity"]) > $timeout_duration) {
    $_SESSION = [];
    session_destroy();
    header("Location: " . BASE_URL . "/login.php?timeout=1");
    exit();
}
$_SESSION["last_activity"] = time();

// Role-Based Access Control (RBAC)
function check_role($required_role) {
    if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== $required_role) {
        header("Location: " . BASE_URL . "/index.php?error=unauthorized");
        exit();
    }
}
?>
