<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$id = $data["id"] ?? 0;

if ($id == 0) {
    echo json_encode(["success" => false, "message" => "ID invalide"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM animals WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(["success" => true]);
?>
