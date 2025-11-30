<?php
require "config.php";

$stats = [];

$stats["animals_total"] = $conn->query("SELECT COUNT(*) FROM animals")->fetchColumn();

$stats["animals_available"] = $conn->query("SELECT COUNT(*) FROM animals WHERE status='available'")->fetchColumn();

$stats["animals_adopted"] = $conn->query("SELECT COUNT(*) FROM animals WHERE status='adopted'")->fetchColumn();

$stats["requests_total"] = $conn->query("SELECT COUNT(*) FROM adoption_requests")->fetchColumn();

$adopt = $conn->query("
SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS total
FROM adoption_requests
WHERE status='approved'
GROUP BY month ORDER BY month ASC
")->fetchAll(PDO::FETCH_ASSOC);

$stats["adoptions_per_month"] = $adopt;

$species = $conn->query("
SELECT species, COUNT(*) AS total
FROM animals
GROUP BY species
")->fetchAll(PDO::FETCH_ASSOC);

$stats["species_distribution"] = $species;

echo json_encode($stats);
?>
