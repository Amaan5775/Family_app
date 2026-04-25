<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if(empty($data['username']) || empty($data['password'])){
    echo json_encode(["status"=>false,"message"=>"Required"]);
    exit;
}

$username = $data['username'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    if(password_verify($password,$user['password'])){

        // ✅ Generate token
        $token = bin2hex(random_bytes(32));

        // ✅ Store token
        $update = $conn->prepare("UPDATE users SET api_token=? WHERE id=?");
        $update->bind_param("si",$token,$user['id']);
        $update->execute();

        // ✅ Send response
        echo json_encode([
            "status"=>true,
            "message"=>"Login success",
            "token"=>$token
        ]);

    } else {
        echo json_encode([
            "status"=>false,
            "message"=>"Wrong password"
        ]);
    }

} else {
    echo json_encode([
        "status"=>false,
        "message"=>"User not found"
    ]);
}
?>