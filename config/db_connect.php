<?php
// Database configuration for XAMPP MySQL
$host = "localhost";
$username = "root";
$password = ""; // Default XAMPP MySQL password is empty
$database = "foodshare_db";

// Connect to MySQL using Procedural MySQLi
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set UTF-8 encoding
mysqli_set_charset($conn, "utf8mb4");

// Automatically detect BASE_URL so links work in /foodshare or localhost:8000
$doc_root = str_replace("\\", "/", realpath($_SERVER["DOCUMENT_ROOT"]));
$project_root = str_replace("\\", "/", realpath(__DIR__ . "/.."));
$base_url = rtrim(str_ireplace($doc_root, "", $project_root), "/");
define("BASE_URL", $base_url);

// Start secure session if not started yet
if (session_status() === PHP_SESSION_NONE) {
    $is_https = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off");
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "httponly" => true,
        "secure" => $is_https,
        "samesite" => "Lax"
    ]);
    session_start();
}
?>
