<?php
require "config.php";

$input = json_decode(file_get_contents("php://input"), true);

$id = $input["id"];

$stmt = $conn->prepare("DELETE FROM adoption_requests WHERE id = ?");

if ($stmt->execute([$id])) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>