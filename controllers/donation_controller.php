<?php
// CONTROLLER: Handles Application Logic & Validation for the Donation Module

function validate_donation_input($post_data) {
    $errors = [];

    $food_name = trim($post_data["food_name"] ?? "");
    $category_id = (int)($post_data["category_id"] ?? 0);
    $quantity = trim($post_data["quantity"] ?? "");
    $description = trim($post_data["description"] ?? "");
    $location = trim($post_data["location"] ?? "");
    $expiry_date = trim($post_data["expiry_date"] ?? "");

    // Regex validation for food name
    if (!preg_match("/^[a-zA-Z0-9\s\-,()&]{2,150}$/", $food_name)) {
        $errors[] = "Food name must be 2 to 150 valid characters.";
    }

    if ($category_id <= 0) {
        $errors[] = "Please select a valid food category.";
    }

    // Regex validation for quantity (e.g., '10 Packets', '5 kg')
    if (!preg_match("/^[a-zA-Z0-9\s\.\-\/]{1,50}$/", $quantity)) {
        $errors[] = "Please enter a valid quantity (e.g. 10 Packets or 5 kg).";
    }

    if (strlen($description) < 5) {
        $errors[] = "Description must be at least 5 characters long.";
    }

    if (strlen($location) < 3) {
        $errors[] = "Pickup location must be at least 3 characters long.";
    }

    if (empty($expiry_date) || $expiry_date < date("Y-m-d")) {
        $errors[] = "Expiry date cannot be in the past.";
    }

    return [
        "errors" => $errors,
        "data" => [
            "food_name" => $food_name,
            "category_id" => $category_id,
            "quantity" => $quantity,
            "description" => $description,
            "location" => $location,
            "expiry_date" => $expiry_date
        ]
    ];
}

function get_status_badge_class($status) {
    if ($status === "available") {
        return "bg-success";
    } elseif ($status === "requested") {
        return "bg-warning text-dark";
    } elseif ($status === "completed") {
        return "bg-primary";
    } else {
        return "bg-danger";
    }
}
?>
