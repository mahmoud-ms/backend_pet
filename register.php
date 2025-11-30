<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data["username"] ?? "";
$email    = $data["email"] ?? "";
$password = $data["password"] ?? "";

if (empty($username) || empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Tous les champs sont obligatoires"]);
    exit;
}

$check = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
$check->execute([$username, $email]);

if ($check->rowCount() > 0) {
    echo json_encode(["success" => false, "message" => "Nom d'utilisateur ou email déjà utilisé"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'client')");
$stmt->execute([$username, $email, $password]);

echo json_encode(["success" => true, "message" => "Inscription réussie !"]);
?>
