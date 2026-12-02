<?php
header("Content-Type: application/json; charset=UTF-8");

require_once "../config/db_connect.php";

$search = trim($_GET["search"] ?? "");
$category_id = (int)($_GET["category_id"] ?? 0);

// Build query for available and non-expired donations
$sql = "SELECT d.donation_id, d.food_name, d.quantity, d.description, d.location, d.expiry_date, d.status,
               c.category_id, c.category_name, u.name AS donor_name
        FROM donations d
        JOIN categories c ON d.category_id = c.category_id
        JOIN users u ON d.donor_id = u.user_id
        WHERE d.status = 'available' AND d.expiry_date >= CURDATE()";

$params = [];
$types = "";

if ($search !== "") {
    $sql .= " AND (d.food_name LIKE ? OR d.location LIKE ? OR d.description LIKE ?)";
    $like_search = "%" . $search . "%";
    $params[] = $like_search;
    $params[] = $like_search;
    $params[] = $like_search;
    $types .= "sss";
}

if ($category_id > 0) {
    $sql .= " AND d.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

$sql .= " ORDER BY d.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare database query."
    ]);
    exit();
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to retrieve food donations."
    ]);
    mysqli_stmt_close($stmt);
    exit();
}

$result = mysqli_stmt_get_result($stmt);
$donations = [];

// Default food image URL per category (with local fallback)
$category_images = [
    "Cooked Food" => "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80",
    "Dry Food" => "https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80",
    "Bakery & Snacks" => "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80",
    "Fruits & Vegetables" => "https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&w=600&q=80",
    "Beverages" => "https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=600&q=80"
];
$default_image = BASE_URL . "/assets/images/food-card.svg";

while ($row = mysqli_fetch_assoc($result)) {
    $cat_name = $row["category_name"];
    $row["image_url"] = isset($category_images[$cat_name]) ? $category_images[$cat_name] : $default_image;
    $donations[] = $row;
}

mysqli_stmt_close($stmt);

echo json_encode([
    "status" => "success",
    "count" => count($donations),
    "donations" => $donations
]);
?>
