<?php
require "config.php";

header("Content-Type: application/json");

$stmt = $conn->prepare("
    SELECT ar.*, a.name as animal_name 
    FROM adoption_requests ar 
    LEFT JOIN animals a ON ar.animal_id = a.id 
    ORDER BY ar.created_at DESC
");
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($result);
?>