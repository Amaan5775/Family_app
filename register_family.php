<?php
header("Content-Type: application/json");
include "auth.php";

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

// ✅ Validate required fields
if (empty($data['head_name']) || empty($data['ward'])) {
    echo json_encode([
        "status" => false,
        "message" => "Head name and ward are required"
    ]);
    exit;
}

// ✅ Assign values (use ?? to avoid errors)
$head_name = $data['head_name'] ?? null;
$contact_number = $data['contact_number'] ?? null;
$ward = $data['ward'] ?? null;
$address = $data['address'] ?? null;

$socio = $data['socio_economic_status'] ?? null;
$house_type = $data['house_type'] ?? null;
$toilet = $data['toilet_facility'] ?? null;
$water = $data['drinking_water_source'] ?? null;

$respondent = $data['respondent_name'] ?? null;
$house_no = $data['house_number'] ?? null;
$religion = $data['religion'] ?? null;
$mother_tongue = $data['mother_tongue'] ?? null;
$social_class = $data['social_class'] ?? null;
$family_type = $data['family_type'] ?? null;
$income = $data['monthly_income'] ?? null;
$ration = $data['ration_card_type'] ?? null;

$consent = isset($data['consent']) && $data['consent'] ? 1 : 0;

// ✅ Insert query
$sql = "INSERT INTO families (
    head_name, contact_number, ward, address,
    socio_economic_status, house_type, toilet_facility, drinking_water_source,
    respondent_name, house_number, religion, mother_tongue,
    social_class, family_type, monthly_income, ration_card_type, consent
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

// ✅ Bind parameters
$stmt->bind_param(
    "ssssssssssssssdis",
    $head_name, $contact_number, $ward, $address,
    $socio, $house_type, $toilet, $water,
    $respondent, $house_no, $religion, $mother_tongue,
    $social_class, $family_type, $income, $ration, $consent
);

// ✅ Execute
if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Family registered successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Error: " . $stmt->error
    ]);
}
?>