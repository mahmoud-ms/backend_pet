<?php
require "config.php";

$input = json_decode(file_get_contents("php://input"), true);

$id = $input["id"];
$status = $input["status"];

$stmt = $conn->prepare("UPDATE adoption_requests SET status = ? WHERE id = ?");

if ($stmt->execute([$status, $id])) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>