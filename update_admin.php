<?php
require "config.php";

$id = $_POST["id"];
$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];

$stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
$stmt->execute([$username, $email, $password, $id]);

echo json_encode(["success" => true]);
?>
