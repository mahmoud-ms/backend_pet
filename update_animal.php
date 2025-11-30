<?php
require "config.php";

$id = $_POST["id"] ?? "";
$name = $_POST["name"] ?? "";
$species = $_POST["species"] ?? "";
$age = $_POST["age"] ?? "";
$description = $_POST["description"] ?? "";
$status = isset($_POST["status"]) ? $_POST["status"] : "available";
$old_image = $_POST["old_image"] ?? "";

$imagePath = $old_image;

$validStatuses = ["available", "reserved", "adopted"];
if (!in_array($status, $validStatuses)) {
    $status = "available";
}

if (isset($_FILES["image"])) {
    $dir = "uploads/";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filename = uniqid() . "_" . basename($_FILES["image"]["name"]);
    $target = $dir . $filename;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
        $imagePath = $target;
    }
}

$stmt = $conn->prepare("UPDATE animals 
SET name=?, species=?, age=?, description=?, status=?, image=? 
WHERE id=?");

$stmt->execute([$name, $species, $age, $description, $status, $imagePath, $id]);

echo json_encode(["success" => true, "message" => "Animal updated"]);
?>
