<?php
include "db.php";

// Get headers
$headers = getallheaders();

// Check if token is sent
if (!isset($headers['Authorization'])) {
    echo json_encode([
        "status" => false,
        "message" => "Token missing"
    ]);
    exit;
}

// Extract token
$authHeader = $headers['Authorization'];
$token = str_replace("Bearer ", "", $authHeader);

// Check token in database
$stmt = $conn->prepare("SELECT * FROM users WHERE api_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "status" => false,
        "message" => "Invalid token"
    ]);
    exit;
}

// If valid → continue
?>