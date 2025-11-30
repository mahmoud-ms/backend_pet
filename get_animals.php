<?php
require "config.php";

$stmt = $conn->query("SELECT * FROM animals ORDER BY id DESC");
$animals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($animals);
?>
