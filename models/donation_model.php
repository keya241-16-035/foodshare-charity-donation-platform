<?php
// MODEL: Handles all Database Operations for the Donation Module (Procedural PHP)

function get_all_categories($conn) {
    $categories = [];
    $result = mysqli_query($conn, "SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }
    return $categories;
}

function get_donations_by_donor($conn, $donor_id) {
    $donations = [];
    $sql = "SELECT d.*, c.category_name
            FROM donations d
            JOIN categories c ON d.category_id = c.category_id
            WHERE d.donor_id = ?
            ORDER BY d.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $donor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $donations[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $donations;
}

function get_donor_donation_by_id($conn, $donation_id, $donor_id) {
    $sql = "SELECT * FROM donations WHERE donation_id = ? AND donor_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $donation_id, $donor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $donation = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $donation;
}

function insert_donation($conn, $donor_id, $category_id, $food_name, $quantity, $description, $location, $expiry_date) {
    $sql = "INSERT INTO donations (donor_id, category_id, food_name, quantity, description, location, expiry_date)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iisssss", $donor_id, $category_id, $food_name, $quantity, $description, $location, $expiry_date);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}

function update_donor_donation($conn, $donation_id, $donor_id, $category_id, $food_name, $quantity, $description, $location, $expiry_date) {
    $sql = "UPDATE donations
            SET category_id = ?, food_name = ?, quantity = ?, description = ?, location = ?, expiry_date = ?
            WHERE donation_id = ? AND donor_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssssii", $category_id, $food_name, $quantity, $description, $location, $expiry_date, $donation_id, $donor_id);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}

function delete_donor_donation($conn, $donation_id, $donor_id) {
    $sql = "DELETE FROM donations WHERE donation_id = ? AND donor_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $donation_id, $donor_id);
    $success = mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return ($success && $affected > 0);
}
?>
