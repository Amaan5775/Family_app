<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['full_name']) || empty($data['username']) || empty($data['password'])) {
    echo json_encode(["status"=>false,"message"=>"Required fields missing"]);
    exit;
}

$password = $data['password'];

// 🔐 Password Validation
if (
    strlen($password) < 6 ||
    !preg_match("/[A-Z]/", $password) ||
    !preg_match("/[a-z]/", $password) ||
    !preg_match("/[0-9]/", $password) ||
    !preg_match("/[\W]/", $password)
) {
    echo json_encode([
        "status"=>false,
        "message"=>"Password must contain uppercase, lowercase, number & special character"
    ]);
    exit;
}

$full_name = $data['full_name'];
$username = $data['username'];
$password = password_hash($password, PASSWORD_DEFAULT);
$email = $data['email'] ?? null;
$phone = $data['phone'] ?? null;

// Check username
$check = $conn->prepare("SELECT id FROM users WHERE username=?");
$check->bind_param("s",$username);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    echo json_encode(["status"=>false,"message"=>"Username exists"]);
    exit;
}

// Insert
$stmt = $conn->prepare("INSERT INTO users (full_name,username,password,email,phone) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss",$full_name,$username,$password,$email,$phone);

if($stmt->execute()){
    echo json_encode(["status"=>true,"message"=>"Registered successfully"]);
}else{
    echo json_encode(["status"=>false,"message"=>"Error"]);
}
?>