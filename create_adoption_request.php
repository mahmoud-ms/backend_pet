<?php
require "config.php";

$input = json_decode(file_get_contents("php://input"), true);

$animal_id = $input["animal_id"];
$name = $input["name"];
$email = $input["email"];
$phone = $input["phone"];
$message = $input["message"];

$stmt = $conn->prepare(
    "INSERT INTO adoption_requests (animal_id, name, email, phone, message, status)
     VALUES (?, ?, ?, ?, ?, 'pending')"
);

if ($stmt->execute([$animal_id, $name, $email, $phone, $message])) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to submit request"]);
}
?>
