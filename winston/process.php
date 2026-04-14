<?php
header("Content-Type: application/json");

// Sample user data (dummy database)
$users = [
    1 => ["name" => "John Doe", "email" => "john@example.com", "age" => 25],
    2 => ["name" => "Jane Smith", "email" => "jane@example.com", "age" => 30],
    3 => ["name" => "Mike Johnson", "email" => "mike@example.com", "age" => 28]
];

// Get ID from request
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if user exists
if (array_key_exists($id, $users)) {
    echo json_encode($users[$id]);
} else {
    echo json_encode(["error" => "User not found"]);
}
?>