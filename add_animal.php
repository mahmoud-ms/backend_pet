<?php
require "config.php";

header('Content-Type: application/json');

// Vérifier la méthode
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Méthode non autorisée"]);
    exit;
}

$name = $_POST["name"] ?? "";
$species = $_POST["species"] ?? "";
$breed = $_POST["breed"] ?? "";
$age = $_POST["age"] ?? "";
$location = $_POST["location"] ?? "";
$description = $_POST["description"] ?? "";
$status = $_POST["status"] ?? "available";

// Validation des champs requis
if (empty($name) || empty($species) || empty($age)) {
    echo json_encode(["success" => false, "message" => "Tous les champs obligatoires doivent être remplis"]);
    exit;
}

$imagePath = "";

// Traiter l'image si existe
if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
    $dir = "uploads/";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    // Validation du type de fichier
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = mime_content_type($_FILES["image"]["tmp_name"]);
    
    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(["success" => false, "message" => "Type de fichier non supporté"]);
        exit;
    }

    // Validation de la taille (max 5MB)
    if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
        echo json_encode(["success" => false, "message" => "L'image est trop volumineuse (max 5MB)"]);
        exit;
    }

    $filename = uniqid() . "_" . basename($_FILES["image"]["name"]);
    $target = $dir . $filename;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
        $imagePath = $target;
    } else {
        echo json_encode(["success" => false, "message" => "Erreur lors du téléchargement de l'image"]);
        exit;
    }
} else {
    echo json_encode(["success" => false, "message" => "Une image est requise"]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO animals (name, species, breed, age, location, description, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $species, $breed, $age, $location, $description, $status, $imagePath]);

    echo json_encode(["success" => true, "message" => "Animal ajouté avec succès"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur base de données: " . $e->getMessage()]);
}
?>