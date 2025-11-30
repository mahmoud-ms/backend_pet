<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

if (empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Champs manquants"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() == 0) {
    echo json_encode(["success" => false, "message" => "Utilisateur introuvable"]);
    exit;
}

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($password !== $user["password"]) {
    echo json_encode(["success" => false, "message" => "Mot de passe incorrect"]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Connexion réussie",
    "role" => $user["role"],
    "user_id" => $user["id"],
    "name" => $user["name"] ?? $user["username"],
    "email" => $user["email"]
]);
?>