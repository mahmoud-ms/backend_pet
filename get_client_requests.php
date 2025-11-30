<?php
require "config.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

// For testing, accept both POST and GET
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    $email = $input["email"];
} else {
    $email = $_GET['email'] ?? '';
}

if (empty($email)) {
    echo json_encode(["error" => "Email is required"]);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT ar.*, a.name as animal_name, a.image as animal_image, a.species as animal_species
        FROM adoption_requests ar 
        LEFT JOIN animals a ON ar.animal_id = a.id 
        WHERE ar.email = ?
        ORDER BY ar.created_at DESC
    ");
    $stmt->execute([$email]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result);
    
} catch (PDOException $e) {
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
?>